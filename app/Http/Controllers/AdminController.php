<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $counts = collect(Application::STATUSES)
            ->mapWithKeys(fn ($status) => [
                $status => Application::where('status', $status)->count(),
            ]);

        $personnel = User::whereIn('role', [
                'personnel',
                'admin',
                'supervisor',
            ])
            ->withCount([
                'assignedApplications as active_cases_count' =>
                    fn ($q) => $q->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled']),
            ])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('admin.dashboard', compact('counts', 'personnel'));
    }

    public function storeAccount(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:users,username',
            ],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
            'role' => [
                'required',
                Rule::in(['personnel', 'supervisor', 'admin']),
            ],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => null,
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
            'is_active' => true,

            // The admin already set the account password.
            'must_change_password' => false,
        ]);

        AuditLog::create([
            'user_id' => Auth::guard('personnel')->id(),
            'event' => 'account.created',
            'target_type' => 'user',
            'target_id' => $user->id,
            'metadata' => [
                'role' => $data['role'],
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with(
            'account_success',
            'Personnel account created successfully.'
        );
    }

    public function updateAccount(
        Request $request,
        User $user
    ): RedirectResponse {
        $actor = Auth::guard('personnel')->user();

        abort_unless($actor && $actor->role === 'admin', 403);

        abort_if(
            $user->id === $actor->id
                && $request->input('role') !== 'admin',
            422,
            'You cannot remove your own administrator role.'
        );

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required',
                'string',
                'max:100',
                'alpha_dash',
                'unique:users,username,' . $user->id,
            ],
            'role' => [
                'required',
                Rule::in([
                    'personnel',
                    'admin',
                    'supervisor',
                    'applicant',
                ]),
            ],
        ]);

        if (
            ($user->role === 'applicant'
                && $data['role'] !== 'applicant')
            || ($user->role !== 'applicant'
                && $data['role'] === 'applicant')
        ) {
            abort(
                422,
                'Account role category cannot be changed between applicant and personnel.'
            );
        }

        $before = [
            'name' => $user->name,
            'username' => $user->username,
            'role' => $user->role,
        ];

        $user->update($data);

        AuditLog::create([
            'user_id' => $actor->id,
            'event' => 'account.updated',
            'target_type' => 'user',
            'target_id' => $user->id,
            'metadata' => [
                'before' => $before,
                'after' => $data,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with(
            'account_success',
            'Account details updated.'
        );
    }

    public function resetPersonnelPassword(
        Request $request,
        User $user
    ): RedirectResponse {
        $actor = Auth::guard('personnel')->user();

        abort_unless($actor && $actor->role === 'admin', 403);

        abort_unless(
            in_array(
                $user->role,
                ['personnel', 'admin', 'supervisor'],
                true
            ),
            404
        );

        $temporary = Str::password(14);

        $user->update([
            'password' => $temporary,
            'must_change_password' => true,
        ]);

        AuditLog::create([
            'user_id' => $actor->id,
            'event' => 'account.password_reset',
            'target_type' => 'user',
            'target_id' => $user->id,
            'metadata' => [
                'must_change_password' => true,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with('temporary_password', [
            'username' => $user->username,
            'password' => $temporary,
        ]);
    }

    public function setActive(
        Request $request,
        User $user
    ): RedirectResponse {
        $actor = Auth::guard('personnel')->user();

        abort_unless($actor && $actor->role === 'admin', 403);

        abort_if(
            $actor->id === $user->id
                && $request->boolean('active') === false,
            422,
            'You cannot deactivate your own account.'
        );

        $data = $request->validate([
            'active' => ['required', 'boolean'],
            'replacement_user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
        ]);

        if (! $data['active']) {
            $open = Application::where(
                    'assigned_social_worker_id',
                    $user->id
                )
                ->whereNotIn('status', ['pgo_funding', 'expired', 'rejected', 'withdrawn', 'cancelled'])
                ->get();

            if ($open->isNotEmpty()) {
                $replacementId = (int) (
                    $data['replacement_user_id'] ?? 0
                );

                $replacement = User::whereKey($replacementId)
                    ->where('is_active', true)
                    ->whereIn('role', ['personnel', 'supervisor'])
                    ->first();

                if (
                    ! $replacement
                    || $replacement->id === $user->id
                ) {
                    return back()->withErrors([
                        'replacement_user_id' =>
                            'Choose an active replacement worker before deactivating this account.',
                    ]);
                }

                DB::transaction(function () use (
                    $open,
                    $replacement,
                    $actor
                ) {
                    foreach ($open as $case) {
                        $old = $case->assigned_social_worker_id;

                        $case->update([
                            'assigned_social_worker_id' => $replacement->id,
                            'assigned_at' => now(),
                        ]);

                        \App\Models\CaseAssignment::create([
                            'application_id' => $case->id,
                            'from_user_id' => $old,
                            'to_user_id' => $replacement->id,
                            'action_by' => $actor->id,
                            'action' => 'forced_reassignment',
                            'reason' =>
                                'Previous assigned account deactivated',
                        ]);
                    }
                });
            }
        }

        $user->update([
            'is_active' => (bool) $data['active'],
        ]);

        AuditLog::create([
            'user_id' => $actor->id,
            'event' => $data['active']
                ? 'account.activated'
                : 'account.deactivated',
            'target_type' => 'user',
            'target_id' => $user->id,
            'metadata' => [
                'replacement_user_id' =>
                    $data['replacement_user_id'] ?? null,
            ],
            'ip_address' => $request->ip(),
        ]);

        return back()->with(
            'account_success',
            $data['active']
                ? 'Account reactivated.'
                : 'Account deactivated; open cases were reassigned where needed.'
        );
    }
}
