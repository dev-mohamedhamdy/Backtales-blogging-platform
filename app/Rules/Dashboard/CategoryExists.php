<?php

namespace App\Rules\Dashboard;

use Closure;
use App\Models\Dashboard\Categories\Category;
use Illuminate\Contracts\Validation\ValidationRule;

class CategoryExists implements ValidationRule
{
    /**
     * Validate that the given category exists in the database.
     *
     * Fails validation if no category with the given ID is found.
     *
     * @param string  $attribute  The name of the attribute under validation
     * @param mixed   $value      The value of the attribute
     * @param Closure $fail       The callback to call on validation failure
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! Category::whereKey($value)->exists()) {
            $fail(__('validation.custom.post.category_exists'));
        }
    }
}
