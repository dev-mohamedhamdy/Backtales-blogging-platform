<?php

namespace App\Http\Requests\Dashboard\Settings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request to validate the Home Page Settings input.
 *
 * This request ensures that:
 *  - 'quote_image' is an optional uploaded image.
 *  - The image must be of type jpg, jpeg, png, or webp.
 *  - The image dimensions meet minimum width and maximum height constraints.
 *  - The image file size does not exceed 5MB (5120 KB).
 *
 * Using a FormRequest centralizes validation logic and keeps the controller clean.
 */
class HomeSettingRequest extends FormRequest {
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
            // Validate 'quote_image' as an optional image with specific types, dimensions, and max size
            'quote_image' => [
                'nullable',                                 // Field is optional
                'image',                                    // Must be an image
                'mimes:jpg,jpeg,png,webp',                  // Allowed file types
                'dimensions:min_width=1200,max_height=235', // Enforce minimum width and maximum height
                'max:5120',                                 // Maximum file size in KB (5MB)
            ],
        ];
    }
}
