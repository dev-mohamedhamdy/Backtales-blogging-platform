<?php

namespace App\Models\Dashboard\Settings;

use Illuminate\Database\Eloquent\Model;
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
}
