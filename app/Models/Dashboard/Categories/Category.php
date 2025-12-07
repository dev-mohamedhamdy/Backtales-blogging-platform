<?php

namespace App\Models\Dashboard\Categories;

use App\Models\Dashboard\Posts\Post;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations; // Enables translation support for specified fields

    // Fields that can be translated; here only 'description' is translatable
    public array $translatable = ['description'];

    // Allow mass assignment on all fields (no guarded fields)
    protected $guarded = [];

    // Use 'name' as the route key instead of the default 'id' for route model binding
    public function getRouteKeyName() {
        return 'name';
    }

    /**
     * Get all posts that belong to this category.
     *
     * Defines a one-to-many relationship with Post,
     * indicating that a category can have multiple posts.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function posts() {
        return $this->hasMany(Post::class);
    }
}