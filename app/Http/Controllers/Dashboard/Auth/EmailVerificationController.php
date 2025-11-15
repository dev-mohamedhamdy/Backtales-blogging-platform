<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Models\Dashboard\Admins\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Services\Dashboard\Auth\AuthMailService;
use App\Http\Requests\Dashboard\Auth\CodeRequest;
use App\Traits\Dashboard\auth\EmailVerificationTrait;
use App\Notifications\Dashboard\Auth\EmailVerifyNotification;

class EmailVerificationController extends Controller {
    use EmailVerificationTrait;

    /** 
     * The currently authenticated admin user instance.
     * 
     * @var Admin
     */
    public Admin $admin;

    /**
     * The authentication mail service instance.
     *
     * @var AuthMailService
     */
    public $authMailService;

    /**
     * Create a new controller instance.
     * Initialize the authenticated admin and mail service.
     */
    public function __construct(){
        // Get the currently logged-in admin user using the "admin" guard
        $this->admin = Auth::guard('admin')->user();  

        // Initialize the mail service with verification type and notification
        $this->authMailService = new AuthMailService(
            $this->admin, 
            "email_verification", 
            new EmailVerifyNotification($this->admin)
        );
    }

    /**
     * Show the email verification view and generate a new security code.
     *
     * @return \Illuminate\View\View
     */
    public function emailVerificationView(){
        // Generate a fresh verification code
        $this->authMailService->generateSecurityCode();

        // Return the verification view with the admin session data
        return view('Dashboard.Pages.Auth.email-verification', [
            'adminSession' => $this->admin
        ]);
    }

    /**
     * Resend the verification code to the admin's email.
     *
     * @return void
     */
    public function emailVerificationResend(){
        // Force regenerate and resend the verification code
        $this->authMailService->generateSecurityCode(true);
    }
    
    /**
     * Check the submitted verification code and process validation.
     *
     * @param  CodeRequest  $request
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function emailVerificationCheck(CodeRequest $request){
        // Merge the submitted code digits into a single string
        $verificationCode = implode("", $request->code);

        // Run the verification process defined in the trait
        return $this->VerificationProcess($verificationCode);
    }
}
