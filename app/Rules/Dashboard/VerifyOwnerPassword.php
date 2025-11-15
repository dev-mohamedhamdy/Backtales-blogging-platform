<?php

namespace App\Rules\Dashboard;

use Closure;
use App\Models\Dashboard\Admins\Admin;
use Illuminate\Support\Facades\Hash;
use Illuminate\Contracts\Validation\ValidationRule;

class VerifyOwnerPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Find the admin with role 'owner'
        $admin = Admin::where('role', 'owner')->first();
        if (! $admin) return; // Exit if no owner exists

        // Check if the provided password matches the owner's hashed password
        if (! Hash::check($value, $admin->password)) {
            $fail(__('validation.custom.password.exists')); // Fail validation with custom message
        }
    }
}
