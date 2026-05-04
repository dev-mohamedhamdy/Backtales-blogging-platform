<?php

namespace App\Models\Dashboard\Admins;

use App\Models\Dashboard\Admins\AdminProfile;
use App\Models\Dashboard\Admins\AdminSecurityCode;
use App\Models\Dashboard\Admins\AdminSettings;
use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Post\Follow;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Cache;

class Admin extends Authenticatable implements MustVerifyEmail
{
    use HasUuids, Notifiable;

    /**
     * The attributes that are not mass assignable.
     *
     * Setting guarded = [] means all attributes are mass assignable.
     * Use with caution to avoid mass assignment vulnerabilities.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden when the model is serialized.
     * Typically hides sensitive data such as passwords.
     *
     * @var array
     */
    protected $hidden = ['password'];

    /**
     * The attributes that should be cast.
     *
     * Casting 'password' to 'hashed' ensures automatic hashing when set.
     *
     * @var array
     */
    protected $casts = [
        'password' => 'hashed',
    ];

    /**
     * Get all security codes associated with the admin.
     *
     * Defines a one-to-many relationship with AdminSecurityCode,
     * indicating that an admin can have multiple security codes.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function securityCodes() {
        return $this->hasMany(AdminSecurityCode::class);
    }

    /**
     * Get the profile associated with the admin.
     *
     * Defines a one-to-one relationship with AdminProfile.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function profile() {
        return $this->hasOne(AdminProfile::class, 'admin_id');
    }

    /**
     * Get the settings associated with the admin.
     *
     * Defines a one-to-one relationship with AdminSettings.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function setting() {
        return $this->hasOne(AdminSettings::class, 'admin_id');
    }

    /**
     * Get all posts created by the admin.
     *
     * Defines a one-to-many relationship with Post,
     * indicating that an admin can have multiple posts.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function posts() {
        return $this->hasMany(Post::class);
    }

    /**
     * Scope a query to only include users who are part of the team.
     *
     * This assumes the model has a relationship named 'profile' and
     * checks the 'show_in_team' column in the related profile table.
     *
     * Usage:
     *  Useer::team()->get();
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeTeam($query) {
        // Filter users where their related profile has 'show_in_team' set to true
        return $query->whereHas('profile', function ($q) {
            $q->where('show_in_team', true);
        });
    }
  
    /**
     * Get all follow relationships associated with this model.
     *
     * Defines a one-to-many relationship between the current model
     * (typically an Author/Admin) and the Follow model.
     *
     * This relationship represents users who follow this entity.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function followers(){
        return $this->hasMany(Follow::class);
    }

    /**
     * The "booted" method of the model.
     *
     * Clears the "admins_team" cache when a record is deleted
     * to ensure the team listing remains accurate.
     *
     * @return void
     */
    protected static function booted()
    {
        static::deleted(function () {

            // Invalidate cached team data
            Cache::forget('admins_team');
        });
    }
}
