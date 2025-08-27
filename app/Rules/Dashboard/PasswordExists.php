<?php

namespace App\Rules\Dashboard;

use App\Models\Admin;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Hash;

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

        // Get email from request (needed to locate the admin)
        $email = $data['email'] ?? null;
        if (! $email) return;

        // Find the admin by email
        $admin = Admin::where('email', $email)->first();
        if (! $admin) return;

        // Check if the given password matches the hashed password in DB
        if (! Hash::check($value, $admin->password)) $fail(__('validation.custom.password.exists'));
    }
}
