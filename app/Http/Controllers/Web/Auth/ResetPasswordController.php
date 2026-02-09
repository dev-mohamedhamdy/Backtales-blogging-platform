<?php

namespace App\Http\Controllers\Web\Auth;

use App\Models\Web\Users\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Services\Web\Auth\AuthMailService;
use App\Http\Requests\Web\Auth\CodeRequest;
use App\Traits\Web\Auth\ResetPasswordTrait;
use App\Http\Requests\Web\Auth\EmailRequest;
use App\Http\Requests\Web\Auth\ResetPasswordRequest;
use App\Notifications\Web\Auth\ResetPasswordNotification;

class ResetPasswordController extends Controller {
    use ResetPasswordTrait;

    /**
     * The user resolved from the email stored in session (may be null).
     *
     * @var User|null
     */
    public ?User $user = null;

    /**
     * Generates/sends reset-password codes and related email notifications.
     *
     * @var AuthMailService
     */
    public AuthMailService $authMailService;

    /**
     * Initialize the controller based on the reset-password flow context.
     * The user is resolved using the email previously stored in session.
     */
    public function __construct(){
        // Resolve the user using the email captured in the first step of the flow.
        $this->user = User::firstWhere('email', Session::get('userEmail'));

        // Prepare the mail service for reset-password context.
        // Note: if $this->user is null, AuthMailService should handle it gracefully
        // (or you should guard against it before using the service).
        $this->authMailService = new AuthMailService(
            $this->user,
            'reset_password',
            new ResetPasswordNotification($this->user)
        );
    }

    /**
     * Display the form where the user enters their email to start password reset.
     *
     * @return \Illuminate\View\View
     */
    public function emailView(){
        return view('Web.Auth.reset-password-email-form');
    }

    /**
     * Store the submitted email in session and move to the verification step.
     *
     * @param  EmailRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function emailProcess(EmailRequest $request){
        // Persist the email in session to keep the flow stateless across requests.
        Session::put('userEmail', $request->email);

        // Proceed to the code verification page.
        return redirect()->route('reset.password.user.verification');
    }

    /**
     * Display the verification page and generate/send a reset code.
     *
     * @return \Illuminate\View\View
     */
    public function verificationView(){
        // Issue a new verification code (and send it via the mail service).
        $this->authMailService->generateSecurityCode();

        // Render the page with the email currently stored in session.
        return view('Web.Auth.reset-password', [
            'email' => Session::get('userEmail'),
        ]);
    }

    /**
     * Force-regenerate and resend a new reset code.
     *
     * @return void
     */
    public function verificationResend(){
        // Recreate the code even if an unexpired one exists, then resend.
        $this->authMailService->generateSecurityCode(true);
    }

    /**
     * Validate the submitted verification code then run the verification flow (trait).
     *
     * @param  CodeRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function verificationCheck(CodeRequest $request){
        // Convert the array of code digits into a single string (e.g., ["1","2","3"] => "123").
        $verificationCode = implode('', $request->code);

        // Delegate verification + next-step routing to the trait.
        return $this->VerificationProcess($verificationCode);
    }

    /**
     * Display the "create new password" form after successful code verification.
     *
     * @return \Illuminate\View\View
     */
    public function resetPasswordView(){
        return view('Web.Auth.reset-password-form');
    }

    /**
     * Update the user's password (actual update logic lives in the trait).
     *
     * @param  ResetPasswordRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function resetPassword(ResetPasswordRequest $request){
        // Apply the password update and handle any post-update actions in the trait.
        return $this->updatePasswordProcess($request);
    }
}
