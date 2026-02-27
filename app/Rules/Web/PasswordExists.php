<?php

namespace App\Rules\Web;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Web\Users\User;
use Illuminate\Contracts\Validation\ValidationRule;

class PasswordExists implements ValidationRule {
    /**
     * Validate that the provided password matches the user's stored password.
     *
     * This rule is primarily used during the sign-in process to verify
     * that the entered password corresponds to the account identified
     * by the provided email address.
     *
     * @param  string  $attribute  The name of the validated attribute.
     * @param  mixed   $value      The password value being validated.
     * @param  \Closure(string): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        // Retrieve all request data to access the email field if present.
        $data = request()->all();

        // Determine the email to validate against:
        // - Use the email from the request if available.
        // - Fallback to the authenticated user's email when applicable.
        $email = $data['email'] ?? Auth::user()?->email;

        // If no email is available, skip validation.
        if (! $email && ! Auth::check()) {
            return;
        }

        // Resolve the target user either by provided email or fallback to the authenticated user.
        $user = $email
            ? User::where('email', $email)->first()
            : Auth::user();

        // If the user does not exist, skip validation
        // (account existence is handled by a separate rule).
        if (! $user) {
            return;
        }

        // Verify that the provided password matches the stored hash.
        if (! Hash::check($value, $user->password)) {
            // Fail validation with a localized error message.
            $fail(__('validation.custom.password.exists'));
        }
    }
}