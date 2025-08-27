<?php

namespace App\Http\Requests\Dashboard\Auth;

use App\Rules\Dashboard\AccountExists;
use App\Rules\Dashboard\PasswordExists;
use Illuminate\Foundation\Http\FormRequest;

class SignInRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        // Allow all users to make this request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Email must be valid and exist in the admin accounts
            "email" => ["required", "email", new AccountExists],

            // Password must be provided and match the stored credentials
            "password" => ["required", new PasswordExists],
        ];
    }
}
