<?php

namespace App\Http\Requests\Dashboard\Settings;

use App\Rules\Dashboard\PostBody;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request to validate the Contact Settings input.
 *
 * This request ensures:
 *  - 'map_path' is a valid URL and contains the word "embed".
 *  - Each element of the 'contact_text' array passes the PostBody validation rule with a 100-character limit.
 *
 * Using a FormRequest centralizes validation logic, keeping controllers clean and maintainable.
 */
class ContactSettingRequest extends FormRequest {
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
            // Validate 'map_path' as an optional URL that must include the word "embed" (case-insensitive)
            'map_path' => [
                'nullable',
                'url',
                'regex:/embed/i',
            ],
            
            // Validate each element of 'contact_text' array using the custom PostBody rule with a 100-character limit
            'contact_text.*' => new PostBody(100),
        ];
    }
}
