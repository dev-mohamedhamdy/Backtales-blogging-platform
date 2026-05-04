<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/**
 * Model representing the "Home" settings for the website.
 *
 * Key features:
 *  - All attributes are mass assignable, as $guarded is empty.
 *  - You can extend this model later with relationships, accessors, or custom methods.
 */
class HomeSetting extends Model
{
    /**
     * The attributes that are not mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = []; // Allow mass assignment on all fields

    /**
     * The "booted" method of the model.
     *
     * Clears the cached home settings whenever the model is saved
     * to ensure fresh data is served on subsequent requests.
     *
     * @return void
     */
    protected static function booted()
    {
        static::saved(function () {
            Cache::forget('home_settings');
        });
    }
}
