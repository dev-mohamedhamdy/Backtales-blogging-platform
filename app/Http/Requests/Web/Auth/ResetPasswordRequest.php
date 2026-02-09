<?php

namespace App\Http\Requests\Web\Auth;

use App\Rules\Web\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest {
    /**
     * Determine whether the current request is allowed to proceed.
     *
     * No authorization logic is enforced here because the reset-password
     * flow itself is already protected by verification steps and middleware.
     *
     * @return bool
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Validation rules for setting a new password.
     *
     * The password must:
     * - Be provided by the user
     * - Match the confirmation field (password_confirmation)
     * - Be at least 8 characters long
     * - Pass the custom StrongPassword rule to enforce security standards
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Validate the new password according to security requirements
            'password' => ['required', 'confirmed', 'min:8', new StrongPassword],
        ];
    }
}
