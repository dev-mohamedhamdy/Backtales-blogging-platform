<?php

namespace App\Models\Dashboard\Users;

use App\Models\Dashboard\Users\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class UserProfile extends Model {
    /**
     * Use UUIDs instead of auto-incrementing IDs.
     */
    use HasUuids;

    /**
     * The attributes that are NOT mass assignable.
     *
     * An empty guarded array means all attributes are mass assignable.
     * Be careful to avoid mass assignment vulnerabilities.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Get the user that owns this profile.
     *
     * Defines an inverse one-to-one (belongsTo) relationship.
     * Each profile belongs to a single user.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
