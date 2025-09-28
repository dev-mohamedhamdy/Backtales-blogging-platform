<?php

namespace App\Models;

use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Foundation\Auth\User as Authenticatable;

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
}
