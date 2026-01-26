<?php

namespace App\Http\Requests\Dashboard\Admins;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAdminRequest extends FormRequest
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

            // Email must be unique except for the current admin
            'email'    => [
                'required',
                'email',
                'max:150',
                Rule::unique('admins', 'email')->ignore($this->admin->id),
            ],

            // Role must be 0, 1, or 2 (admin roles)
            'role'     => 'required|in:0,1,2',

            // Gender is optional but must be 0 or 1 if provided
            'gender'   => 'nullable|in:0,1',
        ];
    }
}
