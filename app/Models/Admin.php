<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Admin extends Authenticatable
{
    use HasUuids;

    /**
     * The attributes that are not mass assignable.
     *
     * Using guarded = [] means all fields are mass assignable.
     */
    protected $guarded = [];

    /**
     * The attributes that should be hidden when serializing.
     *
     * Typically used to hide sensitive data.
     */
    protected $hidden = ['password'];

    /**
     * The attributes that should be cast.
     *
     * Casting password to 'hashed' will automatically hash it when set.
     */
    protected $casts = [
        'password' => 'hashed',
    ];
}
