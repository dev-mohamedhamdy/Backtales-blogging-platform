<?php

namespace App\Http\Requests\Web\Users;

use App\Rules\Web\PasswordExists;
use App\Rules\Web\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

/**
 * Validates user settings update requests.
 *
 * This request supports multiple update flows based on the "type" input.
 * Each type applies a different validation rule set, allowing a single endpoint
 * to handle several settings sections (profile, personal info, social links, etc.).
 *
 * Notes:
 * - This request is designed for AJAX submissions and returns JSON errors (HTTP 200)
 *   to keep front-end consoles clean during async validation failures.
 * - Ensure the controller/action applying this request is protected by auth middleware.
 */
class UserSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * Authorization is allowed here by default. Access control should be enforced
     * via route middleware (e.g., auth) and/or policy checks as needed.
     *
     * @return bool
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * Rule sets are selected based on the "type" parameter:
     * - profile          : Profile info + avatar
     * - presonal_info    : Personal info section (typo kept for compatibility)
     * - social_links     : Social URLs
     * - update_password  : Password update flow (with/without current password)
     * - change_email     : Change email flow (requires password confirmation)
     * - privacy_settings : Privacy flags/preferences
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $type = $this->type;

        // Profile update rules (avatar + basic profile fields)
        if ($type == 'profile') {
            return [
                'avatar' => [
                    'nullable',
                    'image',
                    'mimes:jpeg,png,jpg,webp',
                    'max:5120',              // Max file size in KB (5MB)
                    'dimensions:ratio=1/1',  // Enforce square avatar
                ],
                'f_name'        => 'required|string|max:50|min:3',
                'l_name'        => 'nullable|string|max:50|min:3',
                'personal_info' => 'nullable|string|max:300|min:10',
                'gender'        => 'nullable',
            ];
        }

        // Personal information rules (address/state)
        if ($type == 'presonal_info') {
            return [
                'address' => [
                    'nullable',
                    'string',
                    'max:255',
                ],
                'state' => 'required|string|max:100',
            ];
        }

        // Social links rules (optional URLs)
        if ($type == 'social_links') {
            return [
                'facebook_url' => 'nullable|url|max:255',
                'linkedin_url' => 'nullable|url|max:255',
                'twitter_url'  => 'nullable|url|max:255',
            ];
        }

        // Password update rules:
        // - If password_is_null is true, user sets a password without providing current_password
        // - Otherwise, current_password must match before updating
        if ($type == 'update_password') {
            if ($this->password_is_null) {
                return [
                    'password' => ['required', 'confirmed', 'min:8', new StrongPassword],
                ];
            }

            return [
                'current_password' => ['required', new PasswordExists],
                'password'         => ['required', 'confirmed', 'min:8', new StrongPassword],
            ];
        }

        // Change email rules (requires password confirmation and a unique email)
        if ($type == 'change_email') {
            return [
                'your_password' => ['required', new PasswordExists],
                'new_email'     => 'required|email|max:150|unique:users,email',
            ];
        }

        // Privacy/preferences flags rules (booleans when present)
        if ($type == 'privacy_settings') {
            return [
                'email_login_notification' => 'sometimes|boolean',
                'weekly_report'            => 'sometimes|boolean',
                'show_likes'               => 'sometimes|boolean',
                'show_shared'              => 'sometimes|boolean',
                'show_saved'               => 'sometimes|boolean',
                'show_email_in_profile'    => 'sometimes|boolean',
            ];
        }

        // Fallback: no validation rules for unknown types
        return [];
    }

    /**
     * Handle a failed validation attempt.
     *
     * Overrides the default redirect behavior and returns
     * a JSON response suitable for AJAX forms.
     *
     * @param  \Illuminate\Contracts\Validation\Validator  $validator
     * @throws \Illuminate\Validation\ValidationException
     */
    protected function failedValidation(Validator $validator)
    {
        $response = response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 200);

        throw new ValidationException($validator, $response);
    }
}