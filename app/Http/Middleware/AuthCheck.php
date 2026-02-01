<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AuthCheck
{
    // Part 4: Authentication Middleware handle method
    public function handle(Request $request, Closure $next)
    {
        // Session-based authentication check
        if (!Session::has('user_id')) {
            // Route protection: redirect unauthorized users to login
            return redirect('/login')->with('error', 'Please login to access this page');
        }
        return $next($request);
    }
}
