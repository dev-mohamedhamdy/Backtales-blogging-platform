<?php

namespace App\Models\Web\Pages;

use Illuminate\Database\Eloquent\Model;

/**
 * Represent blocked IP addresses.
 *
 * Used to restrict access or prevent actions
 * (e.g., spam or abuse) based on client IP.
 */
class BlockedIps extends Model {
    /**
     * Allow mass assignment on all attributes.
     */
    protected $guarded = [];
}