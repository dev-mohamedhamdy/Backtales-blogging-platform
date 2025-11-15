<?php

namespace App\Models\Dashboard\Admins;

use App\Models\Dashboard\Admins\Admin;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class AdminSettings extends Model
{
    use HasUuids;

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
     * Define the relationship to the Admin model.
     *
     * Each settings record belongs to one admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin() {
        return $this->belongsTo(Admin::class);
    }
}
