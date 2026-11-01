<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class PasswordChangeController extends Controller
{
    public function edit(Request $request): View
    {
        abort_unless(Auth::guard('personnel')->check() || Auth::guard('applicant')->check(), 403);
        $guard = $request->query('guard');
        if (! in_array($guard, ['personnel', 'applicant'], true) || ! Auth::guard($guard)->check()) {
            $guard = Auth::getDefaultDriver();
        }
        return view('auth.change-password', compact('guard'));
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:10', 'confirmed'],
        ]);
        // The auth middleware selects the guard that authenticated this request.
        // Respect that selection so an applicant password is never checked against
        // a personnel session that may also exist in the same browser.
        $guard = $request->input('guard', Auth::getDefaultDriver());
        if (! in_array($guard, ['personnel', 'applicant'], true) || ! Auth::guard($guard)->check()) {
            $personnelAuthenticated = Auth::guard('personnel')->check();
            $applicantAuthenticated = Auth::guard('applicant')->check();
            abort_unless(($personnelAuthenticated && ! $applicantAuthenticated) || (! $personnelAuthenticated && $applicantAuthenticated), 403);
            $guard = $personnelAuthenticated ? 'personnel' : 'applicant';
        }
        $user = Auth::guard($guard)->user();
        if (! Hash::check((string) $request->input('current_password'), $user->password)) {
            return back()->withErrors(['current_password' => 'The current password is incorrect.']);
        }
        $user->password = (string) $request->input('password');
        $user->must_change_password = false;
        $user->save();
        AuditLog::create(['user_id'=>$user->id,'event'=>'password.changed','target_type'=>'user','target_id'=>$user->id,'metadata'=>['guard'=>$guard],'ip_address'=>$request->ip()]);
        $destination = $guard === 'applicant'
            ? 'applicant.portal'
            : match ($user->role) {
                'admin' => 'admin.dashboard',
                'supervisor' => 'supervisor.dashboard',
                default => 'personnel.dashboard',
            };
        return redirect()->route($destination)->with('success', 'Password changed successfully.');
    }
}
