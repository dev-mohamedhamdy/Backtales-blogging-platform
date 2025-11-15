<?php

namespace App\Http\Requests\Dashboard\Admins;

use App\Rules\Dashboard\PasswordExists;
use App\Rules\Dashboard\StrongPassword;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Validation\ValidationException;

class AdminSettingsRequest extends FormRequest {
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool {
        // Allow all authenticated admins to make this request
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules() {
        $type = $this->type;

        // Validation rules for updating profile
        if($type == 'profile'){
            return [
                'image' => [
                    'nullable',
                    'image',
                    'mimes:jpeg,png,jpg,webp',
                    'max:5120', 
                    'dimensions:ratio=1/1' // Ensure square image
                ],
                'f_name'        => 'required|string|max:50',
                'l_name'        => 'required|string|max:50',
                'personal_info' => 'nullable|string|max:1000',
                'gender'        => 'nullable',
            ];
        }
        
        // Validation rules for personal info
        if($type == 'presonal_info'){
            return [
                'address' => [
                    'nullable',
                    'string',
                    'max:255',
                    'regex:/^[^\d]+$/' // No numbers allowed in address
                ],
                'state'   => 'required|string|max:100'
            ];
        }
        
        // Validation rules for social links
        if($type == 'social_links'){
            return [
                'facebook_url' => 'required|url|max:255',
                'linkedin_url' => 'required|url|max:255',
                'twitter_url'  => 'required|url|max:255',
            ];
        }

        // Validation rules for password update
        if($type == 'update_password'){
            return [
                "current_password" => ["required", new PasswordExists],
                'password' => ['required', 'confirmed', 'min:8', new StrongPassword]
            ];
        }

        // Validation rules for notification and setting preferences
        if($type == 'notification_and_setting_taps'){
            return [
                'daily_activity'=>'nullable',
                'weekly_report'=>'nullable',
                'password_change'=>'nullable',
                'failed_login'=>'nullable',
                'login_alert'=>'nullable',
                'show_email'=>'nullable',
                'show_followers_count'=>'nullable',
                'show_articals_count'=>'nullable',
            ];
        }
    }

    /**
     * Handle a failed validation attempt.
     */
    protected function failedValidation(Validator $validator) {
        // Return JSON response with errors instead of default redirect
        $response = response()->json([
            'status' => false,
            'errors' => $validator->errors(),
        ], 200);

        throw new ValidationException($validator, $response);
    }
}
