<?php

namespace App\Models\Web\Post;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a "save" (bookmark) action performed by a user on a post.
 *
 * This model stores the relationship between a user and a post
 * they have chosen to save for later reference.
 *
 * Notes:
 * - Timestamps are disabled (no created_at / updated_at columns).
 * - A unique constraint on (user_id, post_id) is recommended
 *   to prevent duplicate save records.
 */
class Save extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Proper validation and authorization should be enforced
     * at the controller or service layer.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the user who saved the post.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post associated with this save record.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(){
        return $this->belongsTo(Post::class);
    }
}