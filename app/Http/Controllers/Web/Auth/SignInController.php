<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Auth\SignInRequest;
use App\Jobs\Auth\SendEmailJob;
use App\Models\Web\Users\User;
use App\Notifications\Web\User\LoginNotification;
use Illuminate\Support\Facades\Auth;

class SignInController extends Controller {
    /**
     * Display the sign-in page.
     *
     * This endpoint only renders the authentication view (no business logic).
     */
    public function signinView() {
        // Capture the previous URL as the intended redirect destination,
        // while excluding authentication-related pages (signin/signup) to avoid redirect loops.
        $previousUrl = url()->previous();
        if (!str_contains($previousUrl, 'signin') && !str_contains($previousUrl, 'signup')) {
            session(['url.intended' => $previousUrl]);
        }

        return view('Web.Auth.signin');
    }

    /**
     * Handle the sign-in request.
     *
     * Validates the incoming credentials via SignInRequest, then attempts
     * to authenticate the user using Laravel's Auth facade.
     *
     * Note:
     * - We exclude framework-only fields (_token, remember_me) before attempting login.
     * - The remember flag is read safely using boolean() to support various truthy values.
     */
    public function signinRecord(SignInRequest $request) {
        // Attempt to authenticate the user with the provided credentials.
        $logged = Auth::attempt(
            $request->except('_token', 'remember_me'),
            $request->boolean('remember_me')
        );

        $user = User::where('email', $request->email)->first();
        if($logged && $user->setting->email_login_notification){
            SendEmailJob::dispatch($user, new LoginNotification($user))->delay(now()->addSeconds(10));
        }

        // Redirect the user to their intended destination before login, 
        // or fall back to the home page if no previous destination exists.
        // (In production, ensure you handle failed authentication attempts with proper error messages.)
        return redirect()->intended(route('home'));
    }
}
