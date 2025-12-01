<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Auth\Events\Login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleCheckMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {

            if (Auth::user()->role == 'admin' || Auth::user()->role == 'manager') {
                return $next($request);
            }

            if (Auth::user()->role == 'user') {
                return redirect()->route('home')->with('error', 'You do not have permission to access this page.');
            }
            // Unknown role
            abort(404);
        }

        // If not logged in
        return redirect()->route('login')->with('error', 'Please log in first.');

    }
}
