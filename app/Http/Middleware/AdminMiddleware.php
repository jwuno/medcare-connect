<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::guard('personnel')->user();

        if (
            ! $user
            || $user->role !== 'admin'
            || ! $user->is_active
        ) {
            Auth::guard('personnel')->logout();

            return redirect()->route('personnel.login');
        }

        return $next($request);
    }
}
