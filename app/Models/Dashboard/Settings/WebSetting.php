<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

/**
 * Model representing the "Web" settings for the website.
 *
 * Key features:
 *  - All attributes are mass assignable since $guarded is empty.
 *  - Timestamps are disabled because this model does not track created_at/updated_at.
 *  - Can be extended with relationships, accessors, or custom methods as needed.
 */
class WebSetting extends Model {
    use HasTranslations;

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

    /**
     * The "booted" method of the model.
     *
     * Clears the cached web settings whenever the model is saved
     * to ensure updated configuration is immediately reflected.
     *
     * @return void
     */
    protected static function booted()
    {
        static::saved(function () {
            // Invalidate cached web settings
            Cache::forget('web_settings');
        });
    }

    // Fields that can be translated
    public array $translatable = [
        'footer_description',
    ];
}
