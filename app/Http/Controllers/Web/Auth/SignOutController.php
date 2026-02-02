<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SignOutController extends Controller {
    /**
     * Log the currently authenticated user out of the application.
     *
     * This method:
     * - Terminates the authentication session.
     * - Invalidates the current session to prevent session fixation.
     * - Regenerates the CSRF token for additional security.
     */
    public function signOut(Request $request) {
        // Log the user out of the application.
        Auth::logout();

        // Invalidate the current session to clear all session data.
        $request->session()->invalidate();

        // Regenerate the CSRF token to protect subsequent requests.
        $request->session()->regenerateToken();

        // Redirect the user to the sign-in page after logout.
        return redirect()->route('user.signin');
    }
}
