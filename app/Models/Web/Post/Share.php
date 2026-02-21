<?php

namespace App\Models\Web\Post;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a share action performed by a user on a post.
 *
 * This model records when a user shares a post, typically
 * for analytics and engagement tracking purposes.
 *
 * Notes:
 * - Timestamps are disabled (no created_at / updated_at columns).
 * - Consider adding a unique constraint on (user_id, post_id, platform)
 *   if platform-specific tracking is implemented.
 */
class Share extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Validation and authorization should be handled
     * at the request or service layer.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Indicates whether the model should maintain timestamps.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the user who performed the share action.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the post associated with this share record.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(){
        return $this->belongsTo(Post::class);
    }
}