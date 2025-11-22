<?php

namespace App\Http\Requests\Dashboard\Categories;

use Illuminate\Validation\Rule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     * Here, any authenticated user is allowed to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     * These rules ensure the updated category data is valid before reaching the controller.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // The name field is required, string, max 50 chars, and unique in categories table
            // excluding the current category being updated
            'name' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'name')->ignore($this->category->id),
            ],

            // Each element in description array is required, string, max 300 chars
            'description.*' => 'required|string|max:300',

            // Image is optional, but if present, must be a valid image file,
            // with allowed mime types, max 5MB, and 4:3 aspect ratio
            'image' => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120', 
                'dimensions:ratio=4/3'
            ]
        ];
    }
}
