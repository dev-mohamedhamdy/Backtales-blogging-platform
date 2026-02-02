<?php

namespace App\Rules\Web;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StrongPassword implements ValidationRule {
    /**
     * Validate that the given password meets strong security requirements.
     *
     * This rule enforces basic password strength policies to improve
     * account security and reduce the risk of brute-force attacks.
     *
     * @param  string  $attribute  The name of the validated attribute.
     * @param  mixed   $value      The password value being validated.
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        // Ensure the password contains at least one uppercase letter.
        if (! preg_match('/[A-Z]/', $value)) {
            $fail(__('validation.custom.password.uppercase'));
        }

        // Ensure the password contains at least one lowercase letter.
        if (! preg_match('/[a-z]/', $value)) {
            $fail(__('validation.custom.password.lowercase'));
        }

        // Ensure the password contains at least one numeric character.
        if (! preg_match('/[0-9]/', $value)) {
            $fail(__('validation.custom.password.number'));
        }
    }
}