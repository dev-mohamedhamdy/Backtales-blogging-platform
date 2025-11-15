<?php

namespace App\Rules\Dashboard;

use Closure;
use validation;
use App\Models\Dashboard\Admins\Admin;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Jobs\Dashboard\Auth\SendEmailJob;
use Illuminate\Contracts\Validation\ValidationRule;
use App\Notifications\Dashboard\Admin\FailedLoginNotification;

/**
 * Validation rule to ensure the provided password
 * matches the stored password for the given admin account.
 */
class PasswordExists implements ValidationRule
{
    /**
     * Validate the given attribute.
     *
     * @param string  $attribute  The name of the attribute under validation
     * @param mixed   $value      The value of the attribute
     * @param Closure $fail       The callback to call on validation failure
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Retrieve all request data
        $data = request()->all();

        // Get the email from the request; if not provided, use the currently authenticated admin's email
        // If no email is found, exit the function early
        $email = $data['email'] ?? Auth::guard('admin')->user()->email;
        if (! $email) return;

        // Find the admin by email
        $admin = Admin::where('email', $email)->first();
        if (! $admin) return;

        // Check if the given password matches the hashed password in DB
        if (! Hash::check($value, $admin->password)){
           $fail(__('validation.custom.password.exists')); 
            if($admin->setting->failed_login){
                SendEmailJob::dispatch($admin, new FailedLoginNotification($admin))->delay(now()->addSeconds(10));
            }
        } 
    }
}
