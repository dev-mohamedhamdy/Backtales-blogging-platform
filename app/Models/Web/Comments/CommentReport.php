<?php

namespace App\Models\Web\Comments;

use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a report submitted against a comment.
 *
 * This model is used for moderation purposes, allowing users
 * to flag comments for reasons such as spam, abuse, or policy violations.
 *
 * Each report is associated with a single comment.
 */
class CommentReport extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Ensure proper validation and authorization checks
     * at the request or service layer.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the comment that this report belongs to.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function comment(){
        return $this->belongsTo(Comment::class);
    }
    
    /**
     * Define the relationship between the current model and the User model.
     *
     * This method specifies that the current model belongs to a single user.
     * It assumes the presence of a `user_id` foreign key on this model
     * that references the `id` column on the users table.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }
}