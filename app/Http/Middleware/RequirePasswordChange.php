<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RequirePasswordChange
{
    public function handle(Request $request, Closure $next): Response
    {
        $guard = Auth::getDefaultDriver();
        $user = in_array($guard, ['personnel', 'applicant'], true)
            ? Auth::guard($guard)->user()
            : null;
        if (! $user) {
            $personnel = Auth::guard('personnel')->user();
            $applicant = Auth::guard('applicant')->user();
            if ($personnel && ! $applicant) $user = $personnel;
            elseif ($applicant && ! $personnel) $user = $applicant;
        }
        if ($user && $user->must_change_password && ! $request->routeIs('password.change.*', 'personnel.logout', 'applicant.logout')) {
            return redirect()->route('password.change.edit')
                ->with('warning', 'Please change your temporary password before continuing.');
        }
        return $next($request);
    }
}
