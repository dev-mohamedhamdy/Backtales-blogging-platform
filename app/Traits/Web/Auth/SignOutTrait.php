<?php

namespace App\Traits\Web\Auth;

use Illuminate\Support\Facades\Auth;

/**
 * Trait SignOutTrait
 *
 * Provides reusable logout functionality for web users.
 * Ensures proper session invalidation, CSRF token regeneration,
 * and redirects to the sign-in page.
 */
trait SignOutTrait {

    /**
     * Log the currently authenticated user out of the application.
     *
     * Steps performed:
     * 1. Logs out the user via the Auth facade.
     * 2. Invalidates the current session to remove all session data.
     * 3. Regenerates the CSRF token to secure future requests.
     * 4. Redirects the user to the sign-in route.
     *
     * This trait allows reuse of consistent logout logic across controllers or middleware.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function logOut($request){
        // Log the user out
        Auth::logout();

        // Clear the session
        $request->session()->invalidate();

        // Regenerate CSRF token for security
        $request->session()->regenerateToken();

        // Redirect to the sign-in page
        return redirect()->route('user.signin');
    }
}