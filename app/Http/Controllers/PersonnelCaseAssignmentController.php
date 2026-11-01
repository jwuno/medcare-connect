<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\CaseAssignment;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Validator;
use Illuminate\View\View;
use Illuminate\Validation\ValidationException;

class PersonnelCaseAssignmentController extends Controller
{
    public function workload(Request $request): View
    {
        $actor = Auth::guard('personnel')->user();

        abort_unless(
            $actor && $actor->is_active &&
            in_array($actor->role, ['personnel', 'supervisor'], true),
            403
        );

        $socialWorkers = User::whereIn('role', ['personnel', 'supervisor'])
            ->where('is_active', true)
            ->withCount([
                'assignedApplications as active_cases_count' => fn ($query) =>
                    $query->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled']),
            ])
            ->orderBy('name')
            ->get();

        $selectedWorker = null;
        $assignedCases = collect();

        if ($request->filled('worker')) {
            $selectedWorker = User::whereIn('role', ['personnel', 'supervisor'])
                ->where('is_active', true)
                ->find($request->integer('worker'));

            if ($selectedWorker) {
                $assignedCases = Application::with('client')
                    ->where(
                        'assigned_social_worker_id',
                        $selectedWorker->id
                    )
                    ->latest('assigned_at')
                    ->paginate(10)
                    ->withQueryString();
            }
        }

        return view('personnel.workload.index', compact(
            'socialWorkers',
            'selectedWorker',
            'assignedCases'
        ));
    }

    public function update(
        Request $request,
        Application $application
    ): RedirectResponse {
        $actor = Auth::guard('personnel')->user();

        abort_unless($actor && $actor->is_active, 403);

        $data = $request->validate([
            'action' => [
                'required',
                'in:claim,reassign,release',
            ],
            'assigned_social_worker_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'reason' => [
                'required_if:action,reassign,release',
                'nullable',
                'string',
                'min:5',
                'max:1000',
            ],
            'confirmed' => ['accepted'],
        ]);

        $action = $data['action'];

        /*
         * Enforce role permissions on the server.
         *
         * Personnel: claim only.
         * Supervisor: claim, reassign, release.
         * System Admin: no case assignment actions.
         */
        if ($actor->role === 'personnel') {
            abort_unless($action === 'claim', 403);
        } elseif ($actor->role === 'supervisor') {
            abort_unless(
                in_array($action, ['claim', 'reassign', 'release'], true),
                403
            );
        } else {
            abort(403);
        }

        DB::transaction(function () use (
            $application,
            $actor,
            $data,
            $action,
            $request
        ) {
            $locked = Application::whereKey($application->id)
                ->lockForUpdate()
                ->firstOrFail();

            $oldId = $locked->assigned_social_worker_id;
            $newId = null;

            if ($action === 'claim') {
                if ($oldId !== null) {
                    throw ValidationException::withMessages([
                        'assignment' =>
                            'This case has already been claimed. Refresh the page to see its current assignment.',
                    ]);
                }

                $newId = $actor->id;
            }

            if ($action === 'reassign') {
                $newId = (int) ($data['assigned_social_worker_id'] ?? 0);

                $newWorker = User::whereKey($newId)
                    ->whereIn('role', ['personnel', 'supervisor'])
                    ->where('is_active', true)
                    ->first();

                if (!$newWorker) {
                    throw ValidationException::withMessages([
                        'assigned_social_worker_id' =>
                            'Select an active personnel or supervisor account.',
                    ]);
                }

                if ($oldId === null) {
                    throw ValidationException::withMessages([
                        'assignment' =>
                            'This case is unassigned. Use Claim instead.',
                    ]);
                }

                if ((int) $oldId === $newId) {
                    throw ValidationException::withMessages([
                        'assigned_social_worker_id' =>
                            'Choose a different assignee.',
                    ]);
                }
            }

            if ($action === 'release') {
                if ($oldId === null) {
                    throw ValidationException::withMessages([
                        'assignment' =>
                            'This case is not currently assigned.',
                    ]);
                }

                $newId = null;
            }

            $locked->update([
                'assigned_social_worker_id' => $newId,
                'assigned_at' => $newId ? now() : null,
            ]);

            CaseAssignment::create([
                'application_id' => $locked->id,
                'from_user_id' => $oldId,
                'to_user_id' => $newId,
                'action_by' => $actor->id,
                'action' => $action,
                'reason' => $data['reason'] ?? null,
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'event' => 'case.' . $action,
                'target_type' => 'application',
                'target_id' => $locked->id,
                'metadata' => [
                    'from_user_id' => $oldId,
                    'to_user_id' => $newId,
                    'reason' => $data['reason'] ?? null,
                ],
                'ip_address' => $request->ip(),
            ]);
        });

        return back()->with(
            'success',
            match ($action) {
                'claim' =>
                    'You have taken this case.',
                'reassign' =>
                    'Case reassigned. The change has been recorded.',
                'release' =>
                    'Case released. The change has been recorded.',
            }
        );
    }
}