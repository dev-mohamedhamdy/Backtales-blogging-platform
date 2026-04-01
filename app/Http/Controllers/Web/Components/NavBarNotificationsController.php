<?php

namespace App\Http\Controllers\Web\Components;

use App\Http\Controllers\Controller;
use App\Models\Web\Pages\ContactMessages;

/**
 * Provide navbar notifications data.
 */
class NavBarNotificationsController extends Controller {
    /**
     * Get unread notifications count and latest messages.
     */
    public function data(){
        $baseQuery = ContactMessages::where('status', 'new');

        return [
            'notificationsCount'  => (clone $baseQuery)->count(),
            'latestNotifications' => (clone $baseQuery)->select('id', 'subject', 'created_at')->latest()->take(4)->get(),
        ];
    }
}