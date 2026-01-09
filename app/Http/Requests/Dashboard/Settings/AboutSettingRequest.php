<?php

namespace App\Http\Requests\Dashboard\Settings;

use App\Rules\Dashboard\PostBody;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request to validate the About Settings input.
 *
 * This request ensures that each 'story' input field passes the PostBody validation rule.
 * It centralizes validation logic, keeping controllers clean and maintainable.
 */
class AboutSettingRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize(): bool {
        // Authorization logic can be added here if needed.
        // Returning true allows any authenticated user (or guest, depending on middleware) to make this request.
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array {
        return [
            // Validate each element of the 'story' array using the custom PostBody rule with a 200 character limit
            'story.*' => new PostBody(200),
        ];
    }
}
