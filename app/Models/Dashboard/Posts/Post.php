<?php

namespace App\Models\Dashboard\Posts;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;
use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Post extends Model {
    use HasUuids, HasTranslations;

    // Fields that can be translated
    public array $translatable = [
        'title', 'description', 'content'
    ];

    // Allow mass assignment on all fields
    protected $guarded = [];

    // Use 'post_slug' for route model binding instead of the default 'id'
    public function getRouteKeyName() {
        return 'post_slug';
    }

    /**
     * Get the admin (author) who created the post.
     *
     * Defines an inverse one-to-many relationship with Admin,
     * indicating that a post belongs to a single admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get the category that this post belongs to.
     *
     * Defines an inverse one-to-many relationship with Category,
     * indicating that a post belongs to a single category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category() {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all tags associated with the post.
     *
     * Defines a many-to-many relationship with Tag,
     * indicating that a post can have multiple tags and vice versa.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function tags(){
        return $this->belongsToMany(Tag::class,'post_tag');
    }
}
