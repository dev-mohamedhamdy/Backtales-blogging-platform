<?php

namespace App\Models\Web\Comments;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a comment left by a user on a post.
 *
 * This model handles:
 * - The relationship between a comment and its author (User)
 * - The relationship between a comment and its parent post
 * - Comment interactions (likes/dislikes)
 * - Comment reports (abuse/spam reports)
 */
class Comment extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Note: Ensure request validation is strictly enforced
     * to prevent unintended mass assignment vulnerabilities.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the user who authored the comment.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post that this comment belongs to.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(){
        return $this->belongsTo(Post::class);
    }

    /**
     * Get all interaction records related to this comment.
     *
     * Interactions typically include:
     * - Like
     * - Dislike
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function interactions(){
        return $this->hasMany(CommentInteraction::class);
    }

    /**
     * Get all reports submitted for this comment.
     *
     * Used for moderation and abuse handling.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reports(){
        return $this->hasMany(CommentReport::class);
    }
}