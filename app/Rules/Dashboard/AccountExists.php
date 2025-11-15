<?php

namespace App\Rules\Dashboard;

use App\Models\Dashboard\Admins\Admin;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Validation rule to ensure the provided account (email) exists
 * in the admins table.
 */
class AccountExists implements ValidationRule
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
        // Fail validation if no admin with the given email exists
        if (! Admin::where('email', $value)->exists()) {
            $fail(__('validation.custom.account.exists'));
        }
    }
}
