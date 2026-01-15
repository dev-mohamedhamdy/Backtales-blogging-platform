<?php

namespace App\Traits\Dashboard\auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Jobs\Dashboard\Auth\SendEmailJob;
use App\Notifications\Dashboard\Admin\PasswordChangeNotification;

trait ResetPasswordTrait {
    /**
     * Handle the verification process for password reset.
     *
     * Steps:
     * 1. Verify that the submitted code matches the one stored in DB.
     * 2. Check that the code has not expired.
     * 3. If both are valid → redirect to the password reset form.
     *
     * @param  string  $verificationCode
     * @return \Illuminate\Http\RedirectResponse
     */
    public function VerificationProcess($verificationCode) {
        // Validate the code against the one in DB
        $verify_code = $this->authMailService->verifyCode($verificationCode);

        // Validate the expiration date of the code
        $verify_expire_date = $this->authMailService->verifyExpireDate();

        // If the code is incorrect
        if (! $verify_code) {
            return back()->withErrors([
                'message' => 'The verification code you entered is incorrect.',
            ]);
        }

        // If the code has expired
        if (! $verify_expire_date) {
            return back()->withErrors([
                'message' => 'The verification code has expired. Please request a new one.',
            ]);
        }

        // If code is valid and not expired → redirect to password reset form
        if ($verify_code && $verify_expire_date) {  
            return redirect()->route('reset.password.view');
        }
    }

    /**
     * Handle the actual password reset process.
     *
     * Steps:
     * 1. Update the admin password (hashed).
     * 2. Clear verification session and delete the used security code.
     * 3. Log in the admin automatically after reset.
     * 4. Redirect to the admin dashboard.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePasswordProcess($request) {
        // Update password with hashing
        $updatePassword = $this->admin->update([
            'password' => Hash::make($request->password)
        ]);

        if ($updatePassword) {
            $this->authMailService->endSession();                                       // Clear session flag
            $this->admin->securityCodes()->where('type','reset_password')->delete();    // Remove the reset password code
            Auth::guard('admin')->login($this->admin);                                  // Auto-login the admin
            // Check if the admin has enabled password change notifications
            if ($this->admin->setting->password_change) {
                // Dispatch a queued email job to send a password change notification
                // The email will be sent after a 10-second delay
                SendEmailJob::dispatch($this->admin, new PasswordChangeNotification($this->admin))->delay(now()->addSeconds(10));
            }
        // Redirect the admin based on their role               
        return $this->admin->role == 'owner'? redirect()->route('dashboard') : ($this->admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list') );
        }  
    }
}
