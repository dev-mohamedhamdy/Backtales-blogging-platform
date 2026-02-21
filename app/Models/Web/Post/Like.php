<?php

namespace App\Models\Web\Post;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a "like" interaction performed by a user on a post.
 *
 * This model acts as a pivot-like entity storing the relationship
 * between a user and a post they have liked.
 *
 * Notes:
 * - Timestamps are disabled (no created_at / updated_at columns).
 * - A unique constraint on (user_id, post_id) is strongly recommended
 *   at the database level to prevent duplicate likes.
 */
class Like extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Ensure validation and authorization are enforced
     * at the request or service layer.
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
     * Get the user who liked the post.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post associated with this like.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(){
        return $this->belongsTo(Post::class);
    }
}