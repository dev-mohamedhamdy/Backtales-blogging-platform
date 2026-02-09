<?php

namespace App\Models\Web\Users;

use Illuminate\Database\Eloquent\Model;

class UserSecurityCode extends Model {
    /**
     * Allow mass assignment on all attributes.
     *
     * This model is typically written internally by the system
     * (e.g. when generating verification or reset codes),
     * so no user input is directly trusted here.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Disable timestamps since security codes are usually
     * short-lived and managed manually (e.g. by expiration fields).
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the user that owns this security code.
     *
     * Each security code belongs to a single user and is used
     * for temporary authentication-related actions such as:
     * - Email verification
     * - Password reset
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user(){
        return $this->belongsTo(User::class);
    }
}
