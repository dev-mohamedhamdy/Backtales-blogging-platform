<?php

namespace App\Rules\Dashboard;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validation rule to ensure the given password
 * is strong and meets complexity requirements.
 */
class StrongPassword implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param string  $attribute  The name of the attribute under validation
     * @param mixed   $value      The value of the attribute
     * @param Closure $fail       The callback to call on validation failure
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        // Must contain at least one uppercase letter
        if (!preg_match('/[A-Z]/', $value)) {
            $fail(__('validation.custom.password.uppercase'));
        }

        // Must contain at least one lowercase letter
        if (!preg_match('/[a-z]/', $value)) {
            $fail(__('validation.custom.password.lowercase'));
        }

        // Must contain at least one number
        if (!preg_match('/[0-9]/', $value)) {
            $fail(__('validation.custom.password.number'));
        }

        // Must contain at least one special character
        if (!preg_match('/[@$!%*?&\/]/', $value)) {
            $fail(__('validation.custom.password.special'));
        }
    }
}
