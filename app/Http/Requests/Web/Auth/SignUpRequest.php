<?php

namespace App\Http\Requests\Web\Auth;

use App\Rules\Web\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class SignUpRequest extends FormRequest {
    /**
     * Determine whether the user is authorized to make this request.
     *
     * Registration is publicly accessible, therefore
     * all users are allowed to submit this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Define the validation rules for the sign-up (registration) request.
     *
     * These rules ensure:
     * - First and last names are present, readable, and within valid length limits.
     * - The email address is unique and not already registered.
     * - The password is confirmed, meets minimum length requirements,
     *   and complies with strong password security standards.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            // Validate the user's first name.
            'f_name' => 'required|string|min:3|max:50',

            // Validate the user's last name.
            'l_name' => 'nullable|string|min:3|max:50',

            // Ensure the email address is unique across all users.
            'email' => 'required|max:150|unique:users,email',

            // Enforce password confirmation and strong security rules.
            'password' => [
                'required',
                'confirmed',
                'min:8',
                new StrongPassword,
            ],
        ];
    }
}
