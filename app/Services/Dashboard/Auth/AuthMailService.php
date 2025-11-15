<?php

namespace App\Services\Dashboard\Auth;

use Illuminate\Support\Facades\Session;
use App\Jobs\Dashboard\Auth\SendEmailJob;
use App\Models\Dashboard\Admins\AdminSecurityCode;

class AuthMailService {
    /**
     * Create a new AuthMailService instance.
     *
     * @param  mixed  $admin        The admin instance (recipient)
     * @param  string $type         The type of verification (e.g., "reset_password", "verify_email")
     * @param  mixed  $notification The notification instance to be sent
     */
    public function __construct(public $admin, public $type, public $notification) {
        //
    }
    
    /**
     * Generate a security code and send it via email.
     *
     * - Creates or updates the security code in the database.
     * - Dispatches an email job (delayed by 10 seconds).
     * - Stores a "verify" session key to prevent multiple codes.
     *
     * @param  bool|null  $resend  If true, force re-generation of the code
     * @return void
     */
    public function generateSecurityCode($resend = null){
        if (!Session::has('verify') || $resend) {
            AdminSecurityCode::updateOrCreate(
                [
                    'admin_id' => $this->admin->id,
                    'type'     => $this->type,
                ],
                [
                    'code'       => rand(100000, 999999),   // 6-digit random code
                    'expires_at' => now()->addMinutes(15), // Code expires in 15 minutes
                ]
            );

            // Send the email notification asynchronously with a 10-second delay
            SendEmailJob::dispatch($this->admin, $this->notification)->delay(now()->addSeconds(10));

            // Prevent generating another code in the same session
            Session::put('verify', true);
        }
    }

    /**
     * Check if the provided verification code matches the stored code.
     *
     * Iterates through the admin's security codes and compares the given
     * code with the stored code for the same type.
     *
     * @param  string  $verificationCode
     * @return bool|null Returns true if codes match, false if not, or null if no matching type is found.
     */
    public function verifyCode($verificationCode) {
        foreach($this->admin->securityCodes as $record){
            if($record->type == $this->type){
                return $record->code == $verificationCode;
            }
        };
    }

    /**
     * Verify if the security code of the same type is still valid.
     *
     * Iterates through the admin's security codes and checks whether
     * the expiration date of the matching type is greater than the current time.
     *
     * @return bool|null Returns true if valid, false if expired, or null if not found.
     */
    public function verifyExpireDate() {
        foreach($this->admin->securityCodes as $record){
            if($record->type == $this->type){
                return $record->expires_at > now();
            }
        };
    }

    /**
     * Clear the session verification flag.
     *
     * @return void
     */
    public function endSession() {
        if (Session::has('verify')) {
            Session::forget('verify');
        }
    }
}
