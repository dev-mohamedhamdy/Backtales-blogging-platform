<?php

namespace App\Http\Requests\Dashboard\Admins;

use App\Rules\Dashboard\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;

class CreateAdminRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Allow all authenticated admins to make this request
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
            // First name is required, must be a string, max length 50
            'f_name'   => 'required|string|max:50|min:3',

            // Last name is required, must be a string, max length 50
            'l_name'   => 'required|string|max:50|min:3',

            // Email is required, must be valid, max length 150, and unique in admins table
            'email'    => 'required|email|max:150|unique:admins,email',

            // Password is required, must be confirmed, min 8 chars, and pass StrongPassword rule
            'password' => ['required', 'confirmed', 'min:8', new StrongPassword],

            // Role must be 0, 1, or 2 (e.g., admin roles)
            'role'     => 'required|in:0,1,2',

            // Gender must be 0 or 1 (optional)
            'gender'   => 'in:0,1',
        ];
    }
}
