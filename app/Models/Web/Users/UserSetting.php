<?php

namespace App\Models\Web\Users;

use Illuminate\Database\Eloquent\Model;

/**
 * Represents a user's settings and preference configuration.
 *
 * This model stores user-specific configuration such as:
 * - Privacy preferences
 * - Notification settings
 * - Visibility flags (likes, shares, saved posts, etc.)
 *
 * It maintains a one-to-one relationship with the User model.
 */
class UserSetting extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Ensure incoming data is validated before persisting
     * to prevent unintended mass assignment.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the user that owns these settings.
     *
     * Defines an inverse one-to-one relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }
}