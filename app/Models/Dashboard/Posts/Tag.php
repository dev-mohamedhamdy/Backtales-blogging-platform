<?php

namespace App\Models\Dashboard\Posts;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model {

    // Allow mass assignment on all fields
    protected $guarded = [];

    // Use 'name' for route model binding instead of the default 'id'
    public function getRouteKeyName() {
        return 'name';
    }

    /**
     * Get all posts associated with this tag.
     *
     * Defines a many-to-many relationship with Post,
     * indicating that a tag can belong to multiple posts and vice versa.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function posts(){
        return $this->belongsToMany(Post::class,'post_tag');
    }
}
