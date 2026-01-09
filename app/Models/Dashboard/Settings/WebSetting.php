<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;

/**
 * Model representing the "Web" settings for the website.
 *
 * Key features:
 *  - All attributes are mass assignable since $guarded is empty.
 *  - Timestamps are disabled because this model does not track created_at/updated_at.
 *  - Can be extended with relationships, accessors, or custom methods as needed.
 */
class WebSetting extends Model {
    /**
     * The attributes that are not mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = []; // Allow mass assignment on all fields

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false; // Disable timestamps
}
