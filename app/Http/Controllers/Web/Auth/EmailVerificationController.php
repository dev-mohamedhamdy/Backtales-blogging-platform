<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use App\Models\Web\Users\User;
use Illuminate\Support\Facades\Auth;
use App\Services\Web\Auth\AuthMailService;
use App\Http\Requests\Web\Auth\CodeRequest;
use App\Traits\Web\Auth\EmailVerificationTrait;
use App\Notifications\Web\Auth\EmailVerifyNotification;

class EmailVerificationController extends Controller {
    use EmailVerificationTrait;

    /**
     * The currently authenticated user (Web guard).
     *
     * @var User
     */
    public User $user;

    /**
     * Handles generating and sending verification codes via email.
     *
     * @var AuthMailService
     */
    public AuthMailService $authMailService;

    /**
     * Initialize controller dependencies based on the currently authenticated user.
     */
    public function __construct() {
        // Resolve the currently authenticated user from the default web guard.
        // Note: If you rely on a custom guard, explicitly pass it (e.g., Auth::guard('user')->user()).
        $this->user = Auth::user();

        // Prepare the mail service to generate and send an email verification code.
        $this->authMailService = new AuthMailService(
            $this->user,
            'email_verification',
            new EmailVerifyNotification($this->user)
        );
    }

    /**
     * Display the email verification page and issue a new verification code.
     *
     * @return \Illuminate\View\View
     */
    public function emailVerificationView() {
        // Generate a new verification code (and send it through the service).
        $this->authMailService->generateSecurityCode();

        // Store the previous URL as the intended destination,
        // excluding email verification pages from redirect tracking.
        $previousUrl = url()->previous();
        if (!str_contains($previousUrl, 'user/email/verification')) {
            session(['url.intended' => $previousUrl]);
        }

        // Render the verification page with the authenticated user context.
        return view('Web.Auth.email-verification', ['user' => $this->user]);
    }

    /**
     * Force-regenerate and resend the email verification code.
     *
     * @return void
     */
    public function emailVerificationResend() {
        // Recreate the code even if an unexpired one exists, then resend.
        $this->authMailService->generateSecurityCode(true);
    }

    /**
     * Validate the submitted code then run the verification flow (trait).
     *
     * @param  CodeRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function emailVerificationCheck(CodeRequest $request) {
        // Convert the array of code digits into a single string (e.g., ["1","2","3"] => "123").
        $verificationCode = implode('', $request->code);

        // Delegate the actual verification + post-success actions to the trait.
        return $this->VerificationProcess($verificationCode);
    }
}