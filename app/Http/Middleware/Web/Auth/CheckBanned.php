<?php

namespace App\Http\Middleware\Web\Auth;

use App\Traits\Web\Auth\SignOutTrait;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Class CheckBanned
 *
 * Middleware responsible for preventing banned users from accessing the application.
 * If the authenticated user's status is marked as "ban", they will be logged out
 * and denied further access.
 */
class CheckBanned {
    /**
     * Provides logout functionality via reusable trait.
     */
    use SignOutTrait;

    /**
     * Handle an incoming request.
     *
     * Checks if the currently authenticated user is banned.
     * If banned, the user is logged out and the request is interrupted.
     * Otherwise, the request proceeds normally through the pipeline.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response {
        // Retrieve the currently authenticated user
        $user = Auth::user();

        // If user exists and is banned, force logout
        if ($user && $user->status == 'ban') {
            return $this->logOut($request);
        }

        return $next($request);
    }
}