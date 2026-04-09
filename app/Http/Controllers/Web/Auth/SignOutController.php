<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Traits\Web\Auth\SignOutTrait;
use Illuminate\Http\Request;

/**
 * Class SignOutController
 *
 * Handles user sign-out operations.
 * Delegates the logout process to a reusable trait to ensure consistency
 * across the application.
 */
class SignOutController extends Controller {
    /**
     * Provides centralized logout logic.
     */
    use SignOutTrait;

    /**
     * Log the currently authenticated user out of the application.
     *
     * This method delegates the logout process to the SignOutTrait, which:
     * - Logs out the authenticated user.
     * - Invalidates the current session to prevent session fixation attacks.
     * - Regenerates the CSRF token to enhance security.
     *
     * Keeping this logic in a trait promotes reusability across controllers
     * and middleware.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function signOut(Request $request) {
        return $this->logOut($request);
    }
}