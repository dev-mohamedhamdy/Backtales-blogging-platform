<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

/**
 * Model representing the "Contact" settings for the website.
 *
 * This model uses the Spatie Translatable package to handle multilingual content
 * for the 'contact_text' field.
 *
 * Key features:
 *  - 'contact_text' is translatable, allowing multiple languages.
 *  - All attributes are mass assignable (guarded is empty).
 *  - Timestamps are disabled since this model does not track created_at/updated_at.
 */
class ContactSetting extends Model {
    use HasTranslations;

    /**
     * The attributes that are translatable.
     *
     * @var array<int, string>
     */
    public array $translatable = ['contact_text'];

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
     * Clears the cached contact settings whenever the model is saved
     * to ensure updated configuration is reflected immediately.
     *
     * @return void
     */
    protected static function booted()
    {
        static::saved(function () {

            // Invalidate cached contact settings
            Cache::forget('contact_settings');
        });
    }
}
