<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RedirectIfAuthenticated
{
    public function handle(Request $request, Closure $next, ...$guards)
    {
        $guards = empty($guards) ? [null] : $guards;

        foreach ($guards as $guard) {
            if (Auth::guard($guard)->check()) {
                // Student (default web guard)
                if ($guard === null || $guard === 'web') {
                    return redirect()->route('student.dashboard'); // or RouteServiceProvider::HOME
                }

                // Admin guard
                if ($guard === 'admin') {
                    return redirect()->route('admin.dashboard');
                }
            }
        }

        return $next($request);
    }
}