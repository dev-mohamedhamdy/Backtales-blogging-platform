<?php

namespace App\Rules\Web;

use App\Models\Web\Users\User;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * Class BannedUser
 *
 * Custom validation rule to prevent banned users from authenticating.
 * Checks whether the provided email belongs to a user whose status is marked as "ban".
 */
class BannedUser implements ValidationRule {
    /**
     * Run the validation rule.
     *
     * This method verifies if a user with the given email exists
     * and has a "ban" status. If so, validation fails with a
     * localized error message.
     *
     * @param  string  $attribute  The name of the attribute under validation (e.g., "email")
     * @param  mixed   $value      The value of the attribute (user input email)
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        // Check if the email belongs to a banned user
        if (User::where('email', $value)->where('status', 'ban')->exists()) {
            $fail(__('validation.custom.account.banned'));
        }
    }
}