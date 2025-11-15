<?php

namespace App\Http\Requests\Dashboard\Admins;

use App\Rules\Dashboard\VerifyOwnerPassword;
use Illuminate\Foundation\Http\FormRequest;

class VerifyOwnerRequest extends FormRequest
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
            // Password must be provided and pass the VerifyOwnerPassword rule
            "password" => ["required", new VerifyOwnerPassword],
        ];
    }
}
