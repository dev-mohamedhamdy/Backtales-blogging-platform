<?php

namespace App\Http\Middleware\Dashboard\Auth;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmailNotVerified
{
    /**
     * Handle an incoming request.
     * Prevent access if the admin's email is already verified.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $guard  The authentication guard to use (default: admin)
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, $guard = 'admin'): Response
    {
        // If the authenticated user's email is already verified,
        // redirect them back to the previous page
        if (!is_null(Auth::guard($guard)->user()->email_verified_at)) {
            return redirect()->back();
        }
        
        // Otherwise, allow the request to continue
        return $next($request);
    }
}
