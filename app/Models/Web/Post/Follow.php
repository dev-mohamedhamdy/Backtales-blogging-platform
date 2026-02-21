<?php

namespace App\Models\Web\Post;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Database\Eloquent\Model;

/**
 * Represents a follow relationship between a user and an entity.
 *
 * This model typically stores the association indicating that
 * a user follows a specific author/post owner.
 *
 * Note:
 * - Timestamps are disabled as this table does not track created_at/updated_at.
 * - Ensure a unique constraint (user_id, followed_entity_id) exists at the database level.
 */
class Follow extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Proper validation and authorization must be enforced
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
     * Get the user who initiated the follow action.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }

    /**
     * Get the related post (or followed entity).
     *
     * Defines an inverse one-to-many relationship.
     *
     * Depending on your domain design, this may represent:
     * - A post author
     * - A specific content entity
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post(){
        return $this->belongsTo(Post::class);
    }
}