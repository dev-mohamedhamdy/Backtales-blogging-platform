<?php

namespace App\Http\Requests\Web\Auth;

use App\Rules\Web\AccountExists;
use App\Rules\Web\PasswordExists;
use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest {
    /**
     * Determine whether the user is authorized to make this request.
     *
     * Since this request is related to public authentication,
     * all users are allowed to submit it.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Define the validation rules for the sign-in request.
     *
     * These rules ensure that:
     * - The email is valid and corresponds to an existing account.
     * - The provided password matches the stored credentials.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'email' => [
                'required',
                'email',
                new AccountExists, // Ensure the account exists before attempting authentication.
            ],
            'password' => [
                'required',
                new PasswordExists, // Validate the password against the existing account.
            ],
        ];
    }
}
