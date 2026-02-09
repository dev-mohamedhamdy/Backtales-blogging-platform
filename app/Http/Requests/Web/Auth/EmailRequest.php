<?php

namespace App\Http\Requests\Web\Auth;

use App\Rules\Web\AccountExists;
use Illuminate\Foundation\Http\FormRequest;

class EmailRequest extends FormRequest {
    /**
     * Determine whether the current request is allowed to proceed.
     *
     * No authorization logic is enforced at this layer because
     * access control is handled through routing and middleware.
     *
     * @return bool
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Validation rules for the email submitted in authentication flows
     * (e.g. reset password or account verification).
     *
     * The email must:
     * - Be present in the request
     * - Follow a valid email format
     * - Belong to an existing account (checked via a custom rule)
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Ensure the email exists in the system and is correctly formatted
            'email' => ['required', 'email', new AccountExists],
        ];
    }
}
