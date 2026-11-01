<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PersonnelLoginController extends Controller
{
    /**
     * Display the personnel login page.
     */
    public function create(): View
    {
        return view('auth.personnel-login');
    }

    /**
     * Handle personnel, supervisor, and admin authentication.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = Auth::guard('personnel')->user();

        // Require a password change after an authorized reset.
        if ($user->must_change_password) {
            return redirect()->route('password.change.edit');
        }

        // System administrator: account management.
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // Supervisor / Head Personnel: overall monitoring.
        if ($user->role === 'supervisor') {
            return redirect()->route('supervisor.dashboard');
        }

        // Regular personnel: case management.
        return redirect()->route('personnel.dashboard');
    }

    /**
     * Log the personnel/admin out of the application.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('personnel')->logout();

        /*
         * Do not invalidate the entire session.
         * The applicant guard may also be authenticated
         * in the same browser session.
         */
        $request->session()->regenerateToken();

        return redirect()->route('personnel.login');
    }
}
