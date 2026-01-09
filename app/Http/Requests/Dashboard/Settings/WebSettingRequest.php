<?php

namespace App\Http\Requests\Dashboard\Settings;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Form Request to validate Web Settings input.
 *
 * This request ensures that all website settings inputs are valid, including:
 *  - Logos with correct file type, dimensions, and size
 *  - SEO meta information (description & keywords)
 *  - Footer descriptions if enabled
 *  - Social media URLs if enabled
 *  - Footer copyright text
 *
 * Using a FormRequest centralizes validation logic, keeping controllers clean and maintainable.
 */
class WebSettingRequest extends FormRequest {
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
            // Logos validation
            'logo' => [
                'nullable',                              // Optional field
                'image',                                 // Must be an image
                'mimes:jpg,jpeg,png,svg',                // Allowed file types
                'max:2048',                              // Max size 2MB
                'dimensions:ratio=4/3,min_width=600,min_height=450', // Enforce aspect ratio and minimum dimensions
            ],
            'logo_light' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,svg',
                'max:2048',
                'dimensions:ratio=4/3,min_width=600,min_height=450',
            ],
            
            // SEO Meta
            'meta_description' => [
                'required',
                'string',
                'max:160', // Recommended for SEO
            ],
            'meta_keywords' => [
                'required',
                'string',
                'max:255',
                // Ensure comma-separated keywords
                'regex:/^[^,]+(,[^,]+)+$/',
            ],

            // Footer Description
            'footer_description' => [
                'required_if:is_footer_description,1', // Required if footer description is enabled
                'string',
                'max:255',
            ],

            // Social Media URLs (conditionally required)
            'facebook_url' => [
                'required_if:is_facebook,1',
                'url',
                'max:255',
            ],
            'twitter_url' => [
                'required_if:is_twitter,1',
                'url',
                'max:255',
            ],
            'linkedin_url' => [
                'required_if:is_linkedin,1',
                'url',
                'max:255',
            ],
            'youtube_url' => [
                'required_if:is_youtube,1',
                'url',
                'max:255',
            ],

            // Footer copyright text
            'copyright' => [
                'required',
                'string',
                'max:255',
            ],
        ];
    }
}
