<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Models\Dashboard\Admins\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Session;
use App\Services\Dashboard\Auth\AuthMailService;
use App\Http\Requests\Dashboard\Auth\CodeRequest;
use App\Http\Requests\Dashboard\Auth\EmailRequest;
use App\Http\Requests\Dashboard\Auth\ResetPasswordRequest;
use App\Traits\Dashboard\auth\ResetPasswordTrait;
use App\Notifications\Dashboard\Auth\ResetPasswordNotification;

class ResetPasswordController extends Controller {
    use ResetPasswordTrait;

    /**
     * The admin instance retrieved by session email.
     *
     * @var Admin|null
     */
    public $admin;

    /**
     * The authentication mail service instance.
     *
     * @var AuthMailService
     */
    public $authMailService;

    /**
     * Create a new controller instance.
     * Initialize the admin from session and mail service.
     */
    public function __construct(){
        // Retrieve admin by email stored in session
        $this->admin = Admin::firstWhere('email', Session::get('adminEmail'));  

        // Initialize mail service with reset password context
        $this->authMailService = new AuthMailService(
            $this->admin, 
            "reset_password", 
            new ResetPasswordNotification($this->admin)
        );
    }

    /**
     * Show the email input form for reset password.
     *
     * @return \Illuminate\View\View
     */
    public function emailView(){
        return view('Dashboard.Pages.Auth.reset-password-email-form');
    }

    /**
     * Handle the submitted email, store in session, 
     * and redirect to verification step.
     *
     * @param  EmailRequest  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function emailProcess(EmailRequest $request){
        // Save admin email in session
        Session::put('adminEmail' , $request->email);

        // Redirect to verification page
        return redirect()->route('reset.password.verification');
    }

    /**
     * Show the verification form and generate a code.
     *
     * @return \Illuminate\View\View
     */
    public function verificationView(){
        // Generate and send a new verification code
        $this->authMailService->generateSecurityCode();

        // Return the verification view with the email from session
        return view('Dashboard.Pages.Auth.reset-password', [
            'email' => Session::get('adminEmail')
        ]);
    }

    /**
     * Resend a new verification code.
     *
     * @return void
     */
    public function verificationResend(){
        // Force regenerate and resend the verification code
        $this->authMailService->generateSecurityCode(true);
    }

    /**
     * Validate the submitted verification code.
     *
     * @param  CodeRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function verificationCheck(CodeRequest $request){
        // Merge the submitted code digits into a single string
        $verificationCode = implode("", $request->code);

        // Process the verification logic using the trait
        return $this->VerificationProcess($verificationCode);
    }

    /**
     * Show the reset password form.
     *
     * @return \Illuminate\View\View
     */
    public function resetPasswordView(){
        return view('Dashboard.Pages.Auth.reset-password-form');
    }
    
    /**
     * Handle the reset password request and update the admin password.
     *
     * @param  ResetPasswordRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function resetPassword(ResetPasswordRequest $request){
        // Process password update logic defined in the trait
        return $this->updatePasswordProcess($request);
    }
}
