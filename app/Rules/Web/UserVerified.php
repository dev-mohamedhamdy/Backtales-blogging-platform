<?php

namespace App\Rules\Web;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

/**
 * Ensures that the authenticated user's email address is verified.
 *
 * This rule is typically used in scenarios where certain actions
 * (e.g., commenting, interacting, or submitting content) require
 * a verified email account.
 *
 * Behavior:
 * - If the user is authenticated but email_verified_at is null,
 *   validation fails with a localized error message.
 * - If the user is not authenticated, this rule does not fail
 *   (authentication should be handled separately).
 */
class UserVerified implements ValidationRule {
    /**
     * Execute the validation rule.
     *
     * @param  string   $attribute
     * @param  mixed    $value
     * @param  \Closure(string): void  $fail
     * @return void
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        $user = Auth::user() ?? null;

        // Fail validation if user exists but email is not verified
        if ($user && $user->email_verified_at === null) {
            $fail(__('auth.comments.user-verified'));
        }
    }
}