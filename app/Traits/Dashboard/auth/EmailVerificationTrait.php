<?php

namespace App\Traits\Dashboard\auth;

trait EmailVerificationTrait {
    /**
     * Handle the email verification process.
     *
     * Steps:
     * 1. Verify that the submitted code matches the stored one.
     * 2. Check if the code is still valid (not expired).
     * 3. If valid → mark the admin email as verified, delete the code, and clear the session.
     * 4. If invalid → return back with error messages.
     *
     * @param  string  $verificationCode
     * @return \Illuminate\Http\RedirectResponse
     */
    public function VerificationProcess($verificationCode) {
        // Check if code matches the one stored in DB
        $verify_code = $this->authMailService->verifyCode($verificationCode);
        // Check if code is still valid (not expired)
        $verify_expire_date = $this->authMailService->verifyExpireDate();

        // If the code does not match → return error
        if (! $verify_code) {
            return back()->withErrors([
                'message' => 'The verification code you entered is incorrect.',
            ]);
        }

        // If the code is expired → return error
        if (! $verify_expire_date) {
            return back()->withErrors([
                'message' => 'The verification code has expired. Please request a new one.',
            ]);
        }

        // If both conditions are true → verify email & clean up
        if ($verify_code && $verify_expire_date) {
            $this->admin->update(['email_verified_at' => now()]);                           // Mark email as verified
            $this->admin->securityCodes()->where('type','email_verification')->delete();    // Delete the used email verification code
            $this->authMailService->endSession();                                           // Clear session flag
        // Redirect the admin based on their role
        return $this->admin->role == 'owner'? redirect()->route('dashboard') : ($this->admin->role == 'admin'? redirect()->route('admin.list') : redirect()->route('post.list') );
        }
    }
}
