<?php

namespace App\Http\Requests\Web\Users;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class EmailSubscriberRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            'email' => ['required','string','email:rfc,dns','max:150','min:10','unique:email_subscribers,email'],
            'type' => ['required','string','in:user,guest']
        ];
    }

    /**
     * Handle a failed validation attempt.
     *
     * Overrides the default validation behavior to return a JSON response
     * instead of redirecting. This is useful for AJAX-based form submissions.
     *
     * Response structure:
     * - status: indicates failure
     * - errors: contains validation error messages keyed by input fields
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @return void
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator) {
        // Prepare JSON response with validation errors
        $response = response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 200);

        // Throw validation exception with custom response
        throw new ValidationException($validator, $response);
    }
}
