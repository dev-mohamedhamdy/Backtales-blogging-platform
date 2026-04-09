<?php

use Illuminate\Support\Facades\Broadcast;

/**
 * Define private broadcast channels for real-time dashboard notifications.
 *
 * 1) 'contact-messages' channel:
 *    - Authorized for users with roles 'admin' or 'owner'.
 *    - Uses the 'admin' guard for authentication.
 *
 * 2) 'report-channel' channel:
 *    - Authorized for users with roles 'admin' or 'owner'.
 *    - Uses the 'admin' guard for authentication.
 */
Broadcast::channel('contact-messages', function ($admin) {
    return in_array($admin->role, ['admin', 'owner']);
}, ['guards' => ['admin']]);

Broadcast::channel('report-channel', function ($admin) {
    return in_array($admin->role, ['admin', 'owner']);
}, ['guards' => ['admin']]);