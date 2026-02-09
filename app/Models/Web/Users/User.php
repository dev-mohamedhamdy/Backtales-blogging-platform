<?php

namespace App\Models\Web\Users;

use App\Models\Web\Users\UserProfile;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Web\Users\UserSecurityCode;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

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
}
