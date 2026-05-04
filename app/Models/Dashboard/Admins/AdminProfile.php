<?php

namespace App\Models\Dashboard\Admins;

use App\Models\Dashboard\Admins\Admin;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class AdminProfile extends Model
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
     * Each profile belongs to one admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    
    /**
     * The "booted" method of the model.
     *
     * Manages cache invalidation for the "admins_team" dataset
     * based on the "show_in_team" flag in the profile model.
     *
     * Behavior:
     * - On save: clears cache if the flag was changed or is enabled.
     * - On delete: clears cache if the profile was part of the team.
     *
     * @return void
     */
    protected static function booted()
    {
        // Invalidate cache when profile is saved
        static::saved(function ($profile) {
            // Clear cache if visibility flag changed or is active
            if ($profile->wasChanged('show_in_team') || $profile->show_in_team) {
                Cache::forget('admins_team');
            }
        });

        // Invalidate cache when profile is deleted
        static::deleted(function ($profile) {
            // Clear cache if profile was included in team listing
            if ($profile->show_in_team) {
                Cache::forget('admins_team');
            }
        });
    }
}
