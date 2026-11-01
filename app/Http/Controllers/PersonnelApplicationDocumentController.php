<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PersonnelApplicationDocumentController extends Controller
{
    public function update(
        Request $request,
        Application $application,
        ApplicationDocument $document
    ): RedirectResponse {
        /** @var User|null $personnel */
        $personnel = Auth::guard('personnel')->user();

        if (! $personnel || (int) $document->application_id !== (int) $application->id) {
            abort(404);
        }

        if ($document->status === 'replaced') {
            return back()->withErrors(['document' => 'This is a historical file version and cannot be reviewed again.']);
        }

        // Only personnel assigned to this case may review its documents.
        if (
            ! in_array($personnel->role, ['personnel', 'supervisor'], true)
            || (int) $application->assigned_social_worker_id !== (int) $personnel->id
        ) {
            return back()->withErrors([
                'document' => 'You must be assigned to this case to review its documents.',
            ]);
        }

        // Document checking is locked after the case advances beyond verification.
        $editableStatuses = [
            'submitted',
            'checking',
            'for_compliance',
            'rechecking',
        ];

        if (! in_array($application->status, $editableStatuses, true)) {
            return back()->withErrors([
                'document' => 'Document statuses are locked because this application has moved beyond the checking stage.',
            ]);
        }

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['pending', 'verified', 'for_compliance']),
            ],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        if (
            $data['status'] === 'for_compliance'
            && blank($data['remarks'])
        ) {
            return back()->withErrors([
                'remarks' => 'Provide clear instructions explaining what the applicant needs to correct.',
            ]);
        }

        DB::transaction(function () use (
            $request,
            $application,
            $document,
            $personnel,
            $data
        ) {
            // Lock the application row to reduce conflicting workflow updates.
            $lockedApplication = Application::query()
                ->whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedDocument = ApplicationDocument::query()
                ->whereKey($document->id)
                ->where('application_id', $lockedApplication->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Recheck the workflow after acquiring the lock.
            if (! in_array($lockedApplication->status, [
                'submitted',
                'checking',
                'for_compliance',
                'rechecking',
            ], true)) {
                abort(409, 'This application is no longer in the document-checking stage.');
            }

            if ($lockedDocument->status === 'replaced') {
                abort(409, 'Historical document versions cannot be reviewed again.');
            }
            $previousDocumentStatus = $lockedDocument->status;
            $previousApplicationStatus = $lockedApplication->status;

            $lockedDocument->update([
                'status' => $data['status'],
                'remarks' => $data['remarks'] ?? null,
                'checked_by' => $data['status'] === 'verified'
                    ? $personnel->id
                    : null,
                'checked_at' => $data['status'] === 'verified'
                    ? now()
                    : null,
                'compliance_requested_at' => $data['status'] === 'for_compliance'
                    ? now()
                    : $lockedDocument->compliance_requested_at,
            ]);

            if ($data['status'] === 'verified') {
                \App\Models\AdditionalDocumentRequest::query()
                    ->where('fulfilled_by_document_id', $lockedDocument->id)
                    ->where('status', 'submitted')
                    ->update(['status' => 'fulfilled', 'fulfilled_at' => now()]);
            }

            // Exclude historical uploads that have been replaced.
            $currentDocuments = ApplicationDocument::query()
                ->where('application_id', $lockedApplication->id)
                ->where('status', '!=', 'replaced')
                ->get();

            $hasComplianceRequest = $currentDocuments->contains(
                fn (ApplicationDocument $item) => $item->status === 'for_compliance'
            );

            /*
             * Identify required document categories.
             *
             * Supported labels include:
             * - Medical Certificate
             * - Hospital Bill
             * - Hospital Bill / Statement of Account
             * - Valid ID - [selected ID type]
             *
             * Additional documents may be submitted when applicable.
             */
            $hasMedicalCertificate = $currentDocuments->contains(
                fn (ApplicationDocument $item) =>
                    str_contains(
                        strtolower(trim($item->document_type)),
                        'medical certificate'
                    )
            );

            $hasHospitalBill = $currentDocuments->contains(
                fn (ApplicationDocument $item) =>
                    str_contains(
                        strtolower(trim($item->document_type)),
                        'hospital bill'
                    )
                    || str_contains(
                        strtolower(trim($item->document_type)),
                        'statement of account'
                    )
            );

            $hasValidId = $currentDocuments->contains(
                fn (ApplicationDocument $item) =>
                    str_starts_with(
                        strtolower(trim($item->document_type)),
                        'valid id'
                    )
            );

            $hasIndigency = $currentDocuments->contains(fn (ApplicationDocument $item) => str_contains(strtolower(trim($item->document_type)), 'certificate of indigency'));

            $hasAllRequiredCategories =
                $hasMedicalCertificate
                && $hasHospitalBill
                && $hasValidId
                && $hasIndigency;

            $allCurrentDocumentsVerified = $currentDocuments->isNotEmpty()
                && $currentDocuments->every(
                    fn (ApplicationDocument $item) => $item->status === 'verified'
                );

            // Determine the next application workflow status.
            if ($hasComplianceRequest) {
                $nextApplicationStatus = 'for_compliance';
            } elseif (
                $hasAllRequiredCategories
                && $allCurrentDocumentsVerified
            ) {
                $nextApplicationStatus = 'verified';
            } elseif (
                in_array(
                    $previousApplicationStatus,
                    ['for_compliance', 'rechecking'],
                    true
                )
            ) {
                // Keep the case in the rechecking stage until all current
                // documents have passed review.
                $nextApplicationStatus = 'rechecking';
            } else {
                $nextApplicationStatus = 'checking';
            }

            if ($nextApplicationStatus !== $previousApplicationStatus || $nextApplicationStatus === 'for_compliance') {
                $lockedApplication->update([
                    'status' => $nextApplicationStatus,
                    'compliance_requested_at' => $nextApplicationStatus === 'for_compliance' ? now() : $lockedApplication->compliance_requested_at,
                ]);

                $lockedApplication->statusHistories()->create([
                    'user_id' => $personnel->id,
                    'from_status' => $previousApplicationStatus,
                    'to_status' => $nextApplicationStatus,
                    'action' => 'Application status updated automatically from document checking',
                    'remarks' => $nextApplicationStatus === 'for_compliance'
                        ? ($data['remarks'] ?? null)
                        : null,
                ]);
            }

            AuditLog::create([
                'user_id' => $personnel->id,
                'event' => 'document.status_changed',
                'target_type' => 'application_document',
                'target_id' => $lockedDocument->id,
                'metadata' => [
                    'application_id' => $lockedApplication->id,
                    'document_type' => $lockedDocument->document_type,
                    'from_document_status' => $previousDocumentStatus,
                    'to_document_status' => $data['status'],
                    'from_application_status' => $previousApplicationStatus,
                    'to_application_status' => $nextApplicationStatus,
                    'remarks' => $data['remarks'] ?? null,
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with(
            'document_success',
            'Document status updated. The application workflow status was checked and updated.'
        );
    }
    public function requestAdditional(Request $request, Application $application): RedirectResponse
    {
        /** @var User|null $personnel */
        $personnel = Auth::guard('personnel')->user();
        if (! $personnel || ! in_array($personnel->role, ['personnel', 'supervisor'], true)) abort(403);
        if ((int) $application->assigned_social_worker_id !== (int) $personnel->id) {
            return back()->withErrors(['additional_document' => 'Only the personnel assigned to this case may request an additional document.']);
        }
        if (! in_array($application->status, ['submitted', 'checking', 'for_compliance', 'rechecking'], true)) {
            return back()->withErrors(['additional_document' => 'Additional documents can only be requested during checking or compliance.']);
        }
        $data = $request->validate([
            'document_name' => ['required', 'string', 'max:150'],
            'reason' => ['required', 'string', 'min:5', 'max:2000'],
        ]);
        DB::transaction(function () use ($application, $personnel, $data, $request) {
            $locked = Application::whereKey($application->id)->lockForUpdate()->firstOrFail();
            if (! in_array($locked->status, ['submitted', 'checking', 'for_compliance', 'rechecking'], true)) abort(409, 'This application is locked for document requests.');
            $locked->additionalDocumentRequests()->create([
                'requested_by' => $personnel->id,
                'document_name' => trim($data['document_name']),
                'reason' => trim($data['reason']),
                'status' => 'requested',
                'requested_at' => now(),
            ]);
            $from = $locked->status;
            $locked->update(['status' => 'for_compliance', 'compliance_requested_at' => now()]);
            $locked->statusHistories()->create(['user_id' => $personnel->id, 'from_status' => $from, 'to_status' => 'for_compliance', 'action' => 'Additional document requested', 'remarks' => trim($data['reason'])]);
            AuditLog::create(['user_id' => $personnel->id, 'event' => 'application.additional_document_requested', 'target_type' => 'application', 'target_id' => $locked->id, 'metadata' => ['document_name' => trim($data['document_name']), 'reason' => trim($data['reason'])], 'ip_address' => $request->ip()]);
        });
        return back()->with('document_success', 'Specific additional document request saved and sent to the applicant.');
    }

}