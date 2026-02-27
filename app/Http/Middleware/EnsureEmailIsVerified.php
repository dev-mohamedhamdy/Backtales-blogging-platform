<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Contracts\Auth\MustVerifyEmail;

class EnsureEmailIsVerified {
    /**
     * Handle an incoming request.
     * Ensure that the authenticated user (web/admin) has a verified email.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  string|null  $redirectToRoute  Optional redirect route name
     * @return mixed
     */
    public function handle($request, Closure $next, $redirectToRoute = null)
    {

        // Check if an "admin" user is authenticated
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();

            // Ensure the admin implements MustVerifyEmail contract and is not verified
            if ($admin instanceof MustVerifyEmail && ! $admin->hasVerifiedEmail()) {
                return $request->expectsJson()
                    ? abort(403, 'Your admin email address is not verified.')
                    : Redirect::guest(URL::route($redirectToRoute ?: 'admin.verification.notice'));
            }
        }

        // If the email is verified (or no auth), allow request to continue
        return $next($request);
    }
}
