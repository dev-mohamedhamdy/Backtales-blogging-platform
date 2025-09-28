<?php

namespace App\Http\Requests\Dashboard\Auth;

use App\Rules\Dashboard\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class ResetPasswordRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool {
        // Allow all users to make this request
        // (authorization handled by middleware/guards elsewhere)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Ensures that the new password meets security standards,
     * is confirmed, and at least 8 characters long.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // The "password" field must:
            // - be required
            // - match the "password_confirmation" field (confirmed rule)
            // - have a minimum length of 8 characters
            // - satisfy the custom StrongPassword rule (e.g., uppercase, lowercase, numbers, symbols)
            'password' => ['required', 'confirmed', 'min:8', new StrongPassword],
        ];
    }
}
