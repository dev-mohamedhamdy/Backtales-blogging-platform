<?php

namespace App\Traits\Web\Auth;

trait EmailVerificationTrait {
    /**
     * Handle the email verification flow using a submitted verification code.
     *
     * Flow:
     * - Validate the code matches the latest stored code for the verification type.
     * - Validate the code is not expired.
     * - If valid, mark the user's email as verified, remove used codes, clear session flags,
     *   then redirect to the home page.
     *
     * @param  string  $verificationCode  The user-entered verification code.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verificationProcess(string $verificationCode){
        $isValidCode = $this->authMailService->verifyCode($verificationCode);
        $isNotExpired = $this->authMailService->verifyExpireDate();

        if (! $isValidCode) {
            return back()->withErrors([
                'message' => __('auth.code_incorrect'),
            ]);
        }

        if (! $isNotExpired) {
            return back()->withErrors([
                'message' => __('auth.code_expired'),
            ]);
        }

        $this->user->update(['email_verified_at' => now()]);

        // Delete used verification codes to prevent re-use.
        $this->user->securityCodes()
            ->where('type', 'email_verification')
            ->delete();

        // Clear session flag that prevents generating multiple codes per session.
        $this->authMailService->endSession();

        return redirect()->intended(route('home'));
    }
}
