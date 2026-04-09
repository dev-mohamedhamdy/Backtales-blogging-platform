<?php

namespace App\Http\Requests\Web\Auth;

use App\Rules\Web\AccountExists;
use App\Rules\Web\BannedUser;
use App\Rules\Web\PasswordExists;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Class SignInRequest
 *
 * Handles validation logic for user sign-in requests.
 * Ensures that only valid credentials are processed before authentication.
 */
class SignInRequest extends FormRequest {

    /**
     * Determine whether the user is authorized to make this request.
     *
     * This request is publicly accessible, so authorization is always granted.
     *
     * @return bool
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Validation flow:
     * - Ensures the email field is present and properly formatted.
     * - Confirms that the account exists in the system.
     * - Prevents banned users from attempting authentication.
     * - Verifies that the provided password matches the account credentials.
     *
     * Custom rules are used to encapsulate business logic and keep validation clean.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array {
        return [
            'email' => [
                'required',
                'email',

                // Validate that the account exists
                new AccountExists,

                // Prevent banned users from logging in
                new BannedUser,
            ],

            'password' => [
                'required',

                // Validate password against stored account credentials
                new PasswordExists,
            ],
        ];
    }
}