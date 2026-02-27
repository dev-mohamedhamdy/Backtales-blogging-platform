<?php

namespace App\Http\Requests\Web\Post;

use App\Rules\Web\UserVerified;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Handles validation and authorization for creating a post comment.
 *
 * This request is tailored for AJAX-based submissions and ensures:
 * - Only authenticated users can submit comments
 * - Comment content meets formatting and length constraints
 * - Validation/authorization failures return JSON responses (HTTP 200)
 *   to prevent front-end console errors in asynchronous flows
 */
class CommentRequest extends FormRequest
{
    /**
     * Determine whether the authenticated user is allowed
     * to perform this request.
     *
     * Only authenticated users are permitted to submit comments.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Define the validation rules applied to the incoming request.
     *
     * Validation constraints:
     * - Required field
     * - Must be a string
     * - Minimum length of 3 characters
     * - Maximum length of 500 characters
     * - Must contain at least one alphabetical character
     *   (Arabic or English), preventing numeric-only comments
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'comment' => [
                'required',
                'string',
                'min:3',
                'max:500',
                'regex:/[A-Za-zأ-ي]/',
                new UserVerified
            ],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'comment.regex' => __('auth.comments.regex'),
        ];
    }

    /**
     * Handle failed authorization attempts.
     *
     * Returns a JSON response with HTTP 200 status to maintain
     * a clean AJAX workflow without triggering browser console errors.
     *
     * @return void
     */
    protected function failedAuthorization()
    {
        response()->json([
            'status' => false,
            'errors' => [
                'comment' => __('auth.comments.comment-auth'),
            ],
        ], 200)->send();

        exit;
    }

    /**
     * Handle validation failures.
     *
     * Overrides the default redirect behavior and instead
     * returns structured JSON errors suitable for front-end handling.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        throw new ValidationException(
            $validator,
            response()->json([
                'status' => false,
                'errors' => $validator->errors(),
            ], 200)
        );
    }
}