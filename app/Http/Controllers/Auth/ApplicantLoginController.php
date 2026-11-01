<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ApplicantLoginController extends Controller
{
    /**
     * Display the applicant login page.
     */
    public function create(): View
    {
        return view('auth.applicant-login');
    }

    /**
     * Handle an applicant login request.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        /*
         * Only applicant accounts are allowed to use
         * the applicant login.
         */
        $credentials['role'] = 'applicant';

        if (! Auth::guard('applicant')->attempt(
            $credentials,
            $request->boolean('remember')
        )) {
            return back()
                ->withErrors([
                    'username' => 'The provided credentials are incorrect.',
                ])
                ->onlyInput('username');
        }

        $user = Auth::guard('applicant')->user();
        if (! $user || ! $user->is_active) {
            Auth::guard('applicant')->logout();
            return back()->withErrors(['username' => 'This account is inactive. Please contact PSWDO.'])->onlyInput('username');
        }

        $request->session()->regenerate();

        if ($user->must_change_password) {
            return redirect()->route('password.change.edit');
        }

        return redirect()->intended(
            route('applicant.portal')
        );
    }

    /**
     * Log the applicant out.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('applicant')->logout();

        /*
         * Do not invalidate the entire session.
         *
         * The personnel guard may also be authenticated
         * in this same browser session.
         */
        $request->session()->regenerateToken();

        return redirect()->route('applicant.login');
    }
}