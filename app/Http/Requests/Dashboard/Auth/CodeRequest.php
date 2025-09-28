<?php

namespace App\Http\Requests\Dashboard\Auth;

use Illuminate\Foundation\Http\FormRequest;

class CodeRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool {
        // Allow all users to make this request (handled by middleware/guards elsewhere)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Ensures each part of the code is required and numeric.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Validate each element in the "code" array
            'code.*' => 'required|numeric',
        ];
    }
}
