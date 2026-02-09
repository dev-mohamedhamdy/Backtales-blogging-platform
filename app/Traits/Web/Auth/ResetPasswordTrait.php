<?php

namespace App\Traits\Web\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

trait ResetPasswordTrait {
    /**
     * Validate the submitted reset code and redirect to the password reset form.
     *
     * Checks:
     * - The code matches the stored code for the current verification type.
     * - The code has not expired.
     *
     * @param  string  $verificationCode  The user-entered verification code.
     * @return \Illuminate\Http\RedirectResponse
     */
    public function verificationProcess(string $verificationCode): RedirectResponse {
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

        return redirect()->route('reset.password.user.view');
    }

    /**
     * Update the user's password, clear reset artifacts, and sign them in.
     *
     * Steps:
     * - Hash and persist the new password.
     * - Clear the session flag that prevents multiple code generations.
     * - Delete used reset codes to prevent reuse.
     * - Authenticate the user and redirect home.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function updatePasswordProcess(Request $request): RedirectResponse {
        $updated = $this->user->update([
            'password' => Hash::make($request->password),
        ]);

        if (! $updated) {
            return back()->withErrors([
                'message' => __('auth.something_went_wrong'),
            ]);
        }

        $this->authMailService->endSession();

        // Delete used reset codes to prevent re-use.
        $this->user->securityCodes()
            ->where('type', 'reset_password')
            ->delete();

        Auth::login($this->user);

        return redirect()->route('home');
    }
}
