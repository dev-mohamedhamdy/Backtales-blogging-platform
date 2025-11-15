<?php

namespace App\Models\Dashboard\Admins;

use Illuminate\Database\Eloquent\Model;

class AdminSecurityCode extends Model
{
    /**
     * The attributes that are not mass assignable.
     *
     * Setting guarded = [] makes all attributes mass assignable.
     * Use with caution to avoid mass assignment vulnerabilities.
     *
     * @var array
     */
    protected $guarded = [];

    /**
     * Indicates if the model should be timestamped.
     *
     * Set to false because this table does not need
     * created_at and updated_at columns.
     *
     * @var bool
     */
    public $timestamps = false;

    /**
     * Get the admin that owns the security code.
     *
     * Defines an inverse one-to-many relationship with Admin,
     * indicating that each security code is associated with a single admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin() {
        return $this->belongsTo(Admin::class);
    }
}
