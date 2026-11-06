<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PersonnelApplicationStatusController extends Controller
{
    public function update(
        Request $request,
        Application $application
    ): JsonResponse|RedirectResponse {
        $personnel = Auth::guard('personnel')->user();

        if (! $personnel) {
            abort(403);
        }

        if (
            $personnel->role !== 'admin'
            && (int) $application->assigned_social_worker_id !== (int) $personnel->id
        ) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'This case is assigned to another PSWDO personnel.',
                ], 403);
            }

            return back()->withErrors([
                'status' => 'This case is assigned to another PSWDO personnel.',
            ]);
        }

        $data = $request->validate([
            'status' => [
                'required',
                Rule::in(['approved_for_endorsement', 'pgo_funding']),
            ],
            'remarks' => ['required', 'string', 'min:3', 'max:2000'],
            'confirmed' => ['accepted'],
        ]);

        $current = $application->status;
        $new = $data['status'];

        $transitions = [
            'verified' => ['approved_for_endorsement'],
            'approved_for_endorsement' => ['pgo_funding'],
        ];

        if (
            $new !== $current
            && ! in_array($new, $transitions[$current] ?? [], true)
        ) {
            $message = 'Only verified applications can be approved for endorsement, and only endorsed applications can move to PGO Funding.';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => $message,
                ], 422);
            }

            return back()->withErrors([
                'status' => $message,
            ]);
        }

        DB::transaction(function () use (
            $application,
            $current,
            $new,
            $data,
            $personnel,
            $request
        ) {
            $locked = Application::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->status !== $current) {
                abort(
                    409,
                    'The application stage changed in another session. Refresh and review the current stage.'
                );
            }

            $updates = [
                'status' => $new,
            ];

            if ($new === 'pgo_funding' && ! $locked->pgo_funded_at) {
                $updates['pgo_funded_at'] = now();
            }

            $locked->update($updates);

            if ($new !== $current) {
                $locked->statusHistories()->create([
                    'user_id' => $personnel->id,
                    'from_status' => $current,
                    'to_status' => $new,
                    'action' => 'Application stage changed',
                    'remarks' => $data['remarks'],
                ]);

                AuditLog::create([
                    'user_id' => $personnel->id,
                    'event' => 'application.stage_changed',
                    'target_type' => 'application',
                    'target_id' => $application->id,
                    'metadata' => [
                        'from' => $current,
                        'to' => $new,
                        'remarks' => $data['remarks'],
                    ],
                    'ip_address' => $request->ip(),
                ]);
            }
        });

        $application->refresh();

        $statusLabels = [
            'submitted' => 'Pending for Checking',
            'checking' => 'Checking Application',
            'for_compliance' => 'For Compliance',
            'rechecking' => 'Pending for Rechecking',
            'verified' => 'Verified',
            'approved_for_endorsement' => 'Approved for Endorsement to PGO',
            'pgo_funding' => 'Awaiting for Assistance Release',
            'cancelled' => 'Cancelled',
            'expired' => 'Expired',
        ];

        $message = 'Application stage updated successfully.';

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'application_status' => $application->status,
                'application_status_label' => $statusLabels[$application->status]
                    ?? $application->personnelStatus(),
            ]);
        }

        return back()->with('status_success', $message);
    }

    public function correctAssistanceConfirmation(
        Request $request,
        Application $application
    ): RedirectResponse {
        $personnel = Auth::guard('personnel')->user();

        abort_unless(
            $personnel && in_array($personnel->role, ['personnel', 'supervisor', 'admin'], true),
            403
        );

        if (
            $personnel->role === 'personnel'
            && (int) $application->assigned_social_worker_id !== (int) $personnel->id
        ) {
            return back()->withErrors([
                'assistance_confirmation' => 'Only the assigned personnel may correct this confirmation.',
            ]);
        }

        $data = $request->validate([
            'action' => ['required', Rule::in(['reverse', 'confirm'])],
            'remarks' => ['required', 'string', 'min:5', 'max:2000'],
        ]);

        DB::transaction(function () use ($application, $personnel, $data, $request) {
            $locked = Application::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                $locked->status === 'pgo_funding',
                422,
                'Only applications awaiting assistance release can have receipt confirmation corrected.'
            );

            if ($data['action'] === 'reverse') {
                $locked->update([
                    'assistance_received_at' => null,
                    'assistance_confirmed_by' => null,
                    'assistance_confirmation_reversed_at' => now(),
                    'assistance_confirmation_remarks' => trim($data['remarks']),
                ]);

                $action = 'Assistance receipt confirmation reversed';
            } else {
                $locked->update([
                    'assistance_received_at' => now(),
                    'assistance_confirmed_by' => $personnel->id,
                    'assistance_confirmation_reversed_at' => null,
                    'assistance_confirmation_remarks' => trim($data['remarks']),
                ]);

                $action = 'Assistance receipt confirmed by PSWDO personnel';
            }

            $locked->statusHistories()->create([
                'user_id' => $personnel->id,
                'from_status' => 'pgo_funding',
                'to_status' => 'pgo_funding',
                'action' => $action,
                'remarks' => trim($data['remarks']),
            ]);

            AuditLog::create([
                'user_id' => $personnel->id,
                'event' => 'application.assistance_confirmation_corrected',
                'target_type' => 'application',
                'target_id' => $locked->id,
                'metadata' => [
                    'action' => $data['action'],
                    'remarks' => trim($data['remarks']),
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with(
            'status_success',
            $data['action'] === 'reverse'
                ? 'Assistance receipt confirmation reversed. The eligibility countdown has been cleared.'
                : 'Assistance receipt confirmed. The three-month eligibility countdown has started.'
        );
    }
}