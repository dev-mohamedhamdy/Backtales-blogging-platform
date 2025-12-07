<?php

namespace App\Rules\Dashboard;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PostBody implements ValidationRule
{
    protected int $minLength;

    /**
     * Constructor
     *
     * @param int $minLength Minimum number of characters
     */
    public function __construct(int $minLength = 20)
    {
        $this->minLength = $minLength;
    }

    /**
     * Validate the content of the post body.
     *
     * Checks for empty content and minimum length.
     * Supports multi-language (array) fields.
     *
     * @param  string  $attribute The name of the attribute under validation
     * @param  mixed   $value     The value of the attribute
     * @param  \Closure(string): void  $fail The callback to call on validation failure
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void {
        if (is_array($value)) {

            foreach ($value as $content) {

                $text = trim(strip_tags($content));

                // required
                if (empty($text)) {
                    $fail(__('validation.custom.post.required_multilang'));
                    continue;
                }

                // min length
                if (strlen($text) < $this->minLength) {
                    $fail(__('validation.custom.post.min_multilang', [
                        'min' => $this->minLength
                    ]));
                }
            }

            return;
        }

        // Non-array field
        $text = trim(strip_tags($value));

        if (empty($text)) {
            $fail(__('validation.custom.post.required_multilang'));
        }

        if (strlen($text) < $this->minLength) {
            $fail(__('validation.custom.post.min_multilang', [
                'min' => $this->minLength
            ]));
        }
    }
}
