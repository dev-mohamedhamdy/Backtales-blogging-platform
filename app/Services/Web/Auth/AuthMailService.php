<?php

namespace App\Services\Web\Auth;

use Illuminate\Support\Facades\Session;
use App\Jobs\Auth\SendEmailJob;
use App\Models\Web\Users\UserSecurityCode;

class AuthMailService {
    /**
     * Create a new service instance.
     *
     * @param  mixed   $user         The recipient user model.
     * @param  string  $type         Verification context (e.g., "reset_password", "verify_email").
     * @param  mixed   $notification The notification to be sent.
     */
    public function __construct(public $user, public $type, public $notification){
        //
    }

    /**
     * Create (or refresh) a verification code and email it to the user.
     *
     * Behavior:
     * - Creates/updates a 6-digit code for the current user and type.
     * - Dispatches the mail job with a small delay.
     * - Uses a session flag to limit generating multiple codes in the same session,
     *   unless $resend is explicitly requested.
     *
     * @param  bool|null  $resend  Force generating a new code even if the session flag is set.
     * @return void
     */
    public function generateSecurityCode($resend = null){
        if (! Session::has('verify-user') || $resend) {
            UserSecurityCode::updateOrCreate(
                [
                    'user_id' => $this->user->id,
                    'type'    => $this->type,
                ],
                [
                    'code'       => rand(100000, 999999),
                    'expires_at' => now()->addMinutes(30),
                ]
            );

            // Send the email asynchronously (slight delay improves UX and queue stability).
            SendEmailJob::dispatch($this->user, $this->notification)
                ->delay(now()->addSeconds(10));

            // Mark this session as having generated a code to reduce repeated requests.
            Session::put('verify-user', true);
        }
    }

    /**
     * Determine whether the provided code matches the stored code for the same type.
     *
     * @param  string  $verificationCode
     * @return bool  True if the code matches; otherwise false.
     */
    public function verifyCode($verificationCode){
        foreach ($this->user->securityCodes as $record) {
            if ($record->type === $this->type) {
                return $record->code == $verificationCode;
            }
        }

        return false;
    }

    /**
     * Determine whether the stored code for the current type is not expired.
     *
     * @return bool  True if still valid; otherwise false.
     */
    public function verifyExpireDate(){
        foreach ($this->user->securityCodes as $record) {
            if ($record->type === $this->type) {
                return $record->expires_at > now();
            }
        }

        return false;
    }

    /**
     * Remove the session flag used to limit repeated code generation.
     *
     * @return void
     */
    public function endSession(){
        Session::forget('verify-user');
    }
}
