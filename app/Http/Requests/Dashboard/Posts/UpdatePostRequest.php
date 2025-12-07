<?php

namespace App\Http\Requests\Dashboard\Posts;

use App\Rules\Dashboard\CategoryExists;
use App\Rules\Dashboard\PostBody;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePostRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define the validation rules for updating an existing post.
     */
    public function rules(): array {
        return [
            'title.*' => 'required|string|max:255',
            'description.*' => 'required|string|max:500',
            'body.*' => new PostBody,
            'image' => [
                'image',
                'mimes:jpeg,png,jpg,webp',
                'max:5120',
                'dimensions:ratio=3/2',
            ],
            'category' => [
                'required',
                'numeric',
                new CategoryExists
            ],
            'tags' => 'required|array|min:2|max:14',
        ];
    }
}
