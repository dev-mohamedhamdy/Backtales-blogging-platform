<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;

/**
 * Model representing the "Home" settings for the website.
 *
 * Key features:
 *  - All attributes are mass assignable, as $guarded is empty.
 *  - You can extend this model later with relationships, accessors, or custom methods.
 */
class HomeSetting extends Model {
    /**
     * The attributes that are not mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = []; // Allow mass assignment on all fields
}
