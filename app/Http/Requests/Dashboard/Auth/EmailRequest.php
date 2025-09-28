<?php

namespace App\Http\Requests\Dashboard\Auth;

use App\Rules\Dashboard\AccountExists;
use Illuminate\Foundation\Http\FormRequest;

class EmailRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool {
        // Allow all users to make this request (authorization handled elsewhere)
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * Ensures the email is required, properly formatted, 
     * and exists in the system (via custom rule).
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Validate that the email is required, in correct format,
            // and passes the custom "AccountExists" rule
            "email" => ["required", "email", new AccountExists],
        ];
    }
}
