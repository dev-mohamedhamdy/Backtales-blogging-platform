<?php

namespace App\Models\Web\Pages;

use Illuminate\Database\Eloquent\Model;

/**
 * Represent contact form messages.
 *
 * Stores messages submitted from the Contact Us page,
 * including sender details and message content.
 */
class ContactMessages extends Model {
    /**
     * Allow mass assignment on all attributes.
     */
    protected $guarded = [];
}