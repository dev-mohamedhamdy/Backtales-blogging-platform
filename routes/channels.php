<?php

use Illuminate\Support\Facades\Broadcast;

// Define a private broadcast channel for contact messages
// Only users with 'admin' or 'owner' roles under the 'admin' guard can listen
Broadcast::channel('contact-messages', function ($admin) {
    return in_array($admin->role, ['admin', 'owner']);
}, ['guards' => ['admin']]);