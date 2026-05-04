<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

/**
 * Model representing the "About" settings for the website.
 *
 * This model uses the Spatie Translatable package to handle multilingual content
 * for the 'story' field.
 *
 * Key features:
 *  - 'story' field is translatable.
 *  - All other fields are mass assignable (guarded is empty).
 *  - Timestamps are disabled, as this model does not track created_at/updated_at.
 */
class AboutSetting extends Model {
    use HasTranslations;

    /**
     * The attributes that are translatable.
     *
     * @var array<int, string>
     */
    public array $translatable = ['story'];

    /**
     * The attributes that are not mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = []; // Allow mass assignment for all attributes

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = false; // Disable timestamps

    /**
     * The "booted" method of the model.
     *
     * Clears the cached "about" page settings on save to ensure fresh content.
     *
     * @return void
     */
    protected static function booted()
    {
        static::saved(function () {
            // Invalidate cached about page settings
            Cache::forget('about_settings');
        });
    }
}
