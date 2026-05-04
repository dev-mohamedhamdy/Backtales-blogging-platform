<?php

namespace App\Models\Dashboard\Categories;

use App\Models\Dashboard\Posts\Post;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Category extends Model
{
    use HasTranslations; // Enables translation support for specified fields

    // Fields that can be translated; here only 'description' is translatable
    public array $translatable = ['description'];

    // Allow mass assignment on all fields (no guarded fields)
    protected $guarded = [];

    // Use 'slug' as the route key instead of the default 'id' for route model binding
    public function getRouteKeyName() {
        return 'slug';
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
    
    /**
     * The "booted" method of the model.
     *
     * Used to register model event observers. This implementation:
     * 1) Automatically generates a URL-friendly slug from the category name upon creation.
     * 2) Updates the slug dynamically if the category name is modified during an update.
     *
     * @return void
     */
    protected static function boot() {
        parent::boot();

        // Triggered before a new category is stored in the database
        static::creating(function ($category) {
            $category->slug = str_replace(' ', '-', $category->name);
        });

        // Triggered before an existing category is updated
        static::updating(function ($category) {
            // Only regenerate the slug if the 'name' attribute has been changed
            if ($category->isDirty('name')) {
                $category->slug = str_replace(' ', '-', $category->name);
            }
        });

        // Handle cache invalidation on save
        static::saved(function () {
            Cache::forget('home_top_categories');
        });

        // Handle cache invalidation on delete
        static::deleted(function () {
            Cache::forget('home_top_categories');
        });
    }
}