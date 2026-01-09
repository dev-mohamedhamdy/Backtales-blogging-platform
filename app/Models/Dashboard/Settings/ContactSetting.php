<?php

namespace App\Models\Dashboard\Settings;

use Spatie\Translatable\HasTranslations;
use Illuminate\Database\Eloquent\Model;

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
}
