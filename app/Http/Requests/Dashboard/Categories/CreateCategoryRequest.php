<?php

namespace App\Http\Requests\Dashboard\Categories;

use Illuminate\Foundation\Http\FormRequest;

class CreateCategoryRequest extends FormRequest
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
     * These rules ensure the category data is valid before reaching the controller.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // The name field is required, must be a string, max 50 chars, and unique in categories table
            'name'   => 'required|string|max:50|unique:categories,name',

            // Each element in description array is required, string, max 300 chars
            'description.*'   => 'required|string|max:300',

            // Image must be required, a valid image file, one of the allowed mime types,
            // max size 5MB, and have a 4:3 aspect ratio
            'image' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120', 
                'dimensions:ratio=4/3'
            ]
        ];
    }
}
