<?php

namespace App\Http\Controllers\Dashboard\Components;

use App\Http\Controllers\Controller;
use App\Models\Web\Comments\CommentReport;
use App\Models\Web\Pages\ContactMessages;

/**
 * Class NavBarNotificationsController
 *
 * Responsible for providing notification-related data for the navbar component.
 * This includes unread contact messages and total reports count.
 */
class NavBarNotificationsController extends Controller {
    /**
     * Retrieve notification data for the navbar.
     *
     * Returns:
     * - Total count of unread contact messages.
     * - Latest unread messages (limited to 4 for preview display).
     * - Total number of comment reports.
     *
     * Cloning the base query ensures query reusability without mutation side effects.
     *
     * @return array
     */
    public function data(){
        // Base query for unread contact messages
        $baseQuery = ContactMessages::where('status', 'new');

        return [
            // Total number of unread messages
            'newNotificationsCount'  => (clone $baseQuery)->count(),

            // all number of all messages
            'allNotificationsCount'  => ContactMessages::count(),

            // Latest unread messages for dropdown preview (limited to 4)
            'latestNotifications' => (clone $baseQuery)->select('id', 'subject', 'created_at')->latest()->take(4)->get(),

            // Total number of comment reports
            'reportsCount' => CommentReport::count()
        ];
    }
}