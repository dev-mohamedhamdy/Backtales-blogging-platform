<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Auth\SignUpRequest;
use App\Models\Web\Users\User;
use Illuminate\Support\Facades\Auth;

class SignUpController extends Controller {
    /**
     * Display the sign-up (registration) page.
     *
     * This method is responsible only for rendering the registration view.
     */
    public function signupView() {
        // Capture the previous URL as the intended redirect destination,
        // while excluding authentication-related pages (signin/signup) to avoid redirect loops.
        $previousUrl = url()->previous();
        if (!str_contains($previousUrl, 'signin') && !str_contains($previousUrl, 'signup')) {
            session(['url.intended' => $previousUrl]);
        }

        return view('Web.Auth.signup');
    }

    /**
     * Handle the user registration process.
     *
     * This method:
     * - Validates incoming registration data via SignUpRequest.
     * - Creates a new user record in the database.
     * - Automatically logs in the user after successful registration.
     */
    public function signUpRecord(SignUpRequest $request) {
        // Create a new user using only the allowed input fields.
        $user = User::create($request->except(['_token', 'password_confirmation', 'remember_me']));

        // After successful registration, initialize related profile/settings records and log the user in.
        if ($user) {
            $user->profile()->create([]);
            $user->setting()->create([]);
            Auth::login($user, $request->remember_me);
        }

        // Redirect the authenticated user to their intended destination,
        // or fallback to the home page when no intended URL exists.
        return redirect()->intended(route('home'));
    }
}
