<?php

namespace App\Http\Requests\Web\Pages;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validate Contact Us form input.
 */
class ContactUsRequest extends FormRequest {
    /**
     * Allow all users to submit contact messages.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Define validation rules for contact form fields.
     */
    public function rules(): array {
        return [
            'name'    => 'required|string|min:3|max:100',
            'email'   => 'required|email|max:150',
            'subject' => 'required|string|min:5|max:150',
            'message' => 'required|string|min:20|max:1000',
        ];
    }

    /**
     * Return JSON response on validation failure.
     */
    protected function failedValidation(Validator $validator){
        $response = response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 200);
        throw new ValidationException($validator, $response);
    }
}