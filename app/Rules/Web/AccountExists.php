<?php

namespace App\Rules\Web;

use App\Models\Dashboard\Users\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class AccountExists implements ValidationRule {
    /**
     * Validate that an account exists for the given email address.
     *
     * This rule is used during the sign-in process to ensure
     * the provided email is associated with an existing user
     * before attempting authentication.
     *
     * @param  string  $attribute  The name of the validated attribute.
     * @param  mixed   $value      The value of the attribute being validated.
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        // Check whether a user account exists with the provided email address.
        if (! User::where('email', $value)->exists()) {
            // Fail validation with a localized error message.
            $fail(__('validation.custom.account.exists'));
        }
    }
}