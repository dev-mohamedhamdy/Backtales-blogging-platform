<?php

namespace App\Http\Requests\Web\Auth;

use Illuminate\Foundation\Http\FormRequest;

class CodeRequest extends FormRequest {

    /**
     * Determine whether the current request is allowed to proceed.
     *
     * Authorization is not restricted here because access control
     * is handled at the route or middleware level (auth / guest flows).
     *
     * @return bool
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Validation rules for the verification code input.
     *
     * The verification code is submitted as an array of digits
     * (e.g. multiple inputs for a 4–6 digit code), so each element
     * must be present and contain only numeric characters.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Ensure every digit of the verification code is provided and numeric
            'code.*' => 'required|numeric',
        ];
    }
}
