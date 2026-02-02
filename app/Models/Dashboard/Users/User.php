<?php

namespace App\Models\Dashboard\Users;

use Illuminate\Foundation\Auth\User as Authenticatable;
use App\Models\Dashboard\Users\UserProfile;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class User extends Authenticatable {
    /**
     * Use UUIDs instead of auto-incrementing IDs.
     */
    use HasUuids;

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
}
