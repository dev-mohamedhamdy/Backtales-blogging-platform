<?php

namespace App\Models\Web\Comments;

use Illuminate\Database\Eloquent\Model;

/**
 * Represents an interaction performed on a comment.
 *
 * Typical interaction types may include:
 * - Like
 * - Dislike
 *
 * Each record links a user to a specific comment
 * with a defined interaction type.
 */
class CommentInteraction extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Ensure proper validation at the request/service layer
     * to prevent unintended data injection.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the comment associated with this interaction.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function comment(){
        return $this->belongsTo(Comment::class);
    }
}