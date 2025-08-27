<?php

namespace App\Http\Controllers\Dashboard\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SignOutController extends Controller
{
    /**
     * Handle admin sign-out process.
     *
     * @param Request $request
     * @return \Illuminate\Http\RedirectResponse
     */
    function signOut(Request $request) {
        // Log out the authenticated admin
        Auth::guard('admin')->logout();

        // Invalidate the current session
        $request->session()->invalidate();

        // Regenerate CSRF token for security
        $request->session()->regenerateToken();

        // Redirect to sign-in page
        return redirect()->route('signin');
    }
}
