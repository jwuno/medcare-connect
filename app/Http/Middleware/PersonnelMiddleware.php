<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PersonnelMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('personnel')->user();

        if (
            ! $user ||
            ! in_array($user->role, ['personnel', 'admin', 'supervisor'], true) ||
            ! $user->is_active
        ) {
            return redirect()->route('personnel.login');
        }

        return $next($request);
    }
}