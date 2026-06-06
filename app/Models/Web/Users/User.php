<?php

namespace App\Models\Web\Users;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Comments\Comment;
use App\Models\Web\Comments\CommentReport;
use App\Models\Web\Post\Follow;
use App\Models\Web\Post\Like;
use App\Models\Web\Post\Save;
use App\Models\Web\Post\Share;
use App\Models\Web\Users\UserProfile;
use App\Models\Web\Users\UserSecurityCode;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail {
    /**
     * Use UUIDs instead of auto-incrementing IDs.
     */
    use HasUuids, Notifiable;

    /**
     * The attributes that are NOT mass assignable.
     *
     * An empty guarded array means all attributes are mass assignable.
     * Use carefully to avoid mass assignment vulnerabilities.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden when the model is serialized
     * to arrays or JSON responses.
     *
     * Commonly used to hide sensitive data such as passwords.
     *
     * @var array
     */
    protected $hidden = ['password'];

    /**
     * The attributes that should be type-cast.
     *
     * Casting the password as "hashed" ensures it is automatically
     * hashed whenever it is set on the model.
     *
     * @var array
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Get the user's profile.
     *
     * Defines a one-to-one relationship between User and UserProfile.
     * Each user has exactly one profile record.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile() {
        return $this->hasOne(UserProfile::class, 'user_id');
    }

    /**
     * Get all security codes associated with the current user.
     *
     * This relationship is used to store and manage one-time security codes
     * such as email verification codes or password reset codes.
     * A user may have multiple codes over time (e.g. resend attempts),
     * each represented as a separate record.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function securityCodes(){
        return $this->hasMany(UserSecurityCode::class);
    }

    /**
     * Get all comments created by the user.
     *
     * Defines a one-to-many relationship between the user
     * and their authored comments.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all like records created by the user.
     *
     * Represents posts that the user has liked.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function likes(){
        return $this->hasMany(Like::class);
    }

    /**
     * Get all save (bookmark) records created by the user.
     *
     * Represents posts that the user has saved.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function saves(){
        return $this->hasMany(Save::class);
    }

    /**
     * Get all share records created by the user.
     *
     * Represents posts shared by the user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function shares(){
        return $this->hasMany(Share::class);
    }

    /**
     * Get all follow relationships initiated by the user.
     *
     * Represents authors/entities that the user is following.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function following(){
        return $this->hasMany(Follow::class);
    }

    /**
     * Define the relationship between the current model and comment reports.
     *
     * This method indicates that the current model can have multiple associated
     * comment reports. It assumes a foreign key on the CommentReport model
     * (typically `model_id` or a context-specific key) referencing this model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reports(){
        return $this->hasMany(CommentReport::class);
    }

    /**
     * Get all posts liked by the user.
     *
     * Defines a many-to-many relationship via the "likes" pivot table:
     * - likes.user_id → users.id
     * - likes.post_id → posts.id
     *
     * Results are ordered by latest (based on posts table timestamps).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function likedPosts(){
        return $this->belongsToMany(Post::class, 'likes', 'user_id', 'post_id')->latest();
    }

    /**
     * Get all posts shared by the user.
     *
     * Defines a many-to-many relationship via the "shares" pivot table.
     *
     * Results are ordered by latest (based on posts table timestamps).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function sharedPosts(){
        return $this->belongsToMany(Post::class, 'shares', 'user_id', 'post_id')->latest();
    }

    /**
     * Get all posts saved (bookmarked) by the user.
     *
     * Defines a many-to-many relationship via the "saves" pivot table.
     *
     * Results are ordered by latest (based on posts table timestamps).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function savedPosts(){
        return $this->belongsToMany(Post::class, 'saves', 'user_id', 'post_id')->latest();
    }

    /**
     * Get the user's associated settings record.
     *
     * Defines a one-to-one relationship between the user
     * and their settings/preferences model.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function setting(){
        return $this->hasOne(UserSetting::class);
    }

    /**
     * Determine the user badge based on account age.
     *
     * Badge levels:
     * - expert_reader      : Account older than 5 years
     * - experienced_reader : Account older than 1 year
     * - active_user        : Account older than 1 month
     * - new_user           : Recently created account
     *
     * Returned structure:
     * - class    : Bootstrap/theme color identifier
     * - text_key : Translation key for badge label
     *
     * @return array{class: string, text_key: string}
     */
    public function getBadgeAttribute(): array {

        return match (true) {
            // Users registered for more than 5 years
            $this->created_at <= now()->subYears(5) => [
                'class' => 'warning',
                'text_key' => 'expert_reader',
            ],

            // Users registered for more than 1 year
            $this->created_at <= now()->subYear() => [
                'class' => 'primary',
                'text_key' => 'experienced_reader',
            ],

            // Users registered for more than 1 month
            $this->created_at <= now()->subMonth() => [
                'class' => 'info',
                'text_key' => 'active_user',
            ],

            // Newly registered users
            default => [
                'class' => 'success',
                'text_key' => 'new_user',
            ],
        };
    }
}
