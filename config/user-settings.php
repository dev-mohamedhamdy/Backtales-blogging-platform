<?php

/**
 * User privacy and notification settings keys.
 *
 * This configuration file defines the available boolean flags
 * that control user-level privacy and notification preferences.
 *
 * Each key represents a column in the `user_settings` table
 * and should remain consistent with the database schema.
 *
 * These settings may control:
 * - Login email notifications
 * - Weekly summary reports
 * - Visibility of likes, shares, and saved posts
 * - Email visibility on public profile
 *
 * Usage example:
 *   config('user-settings.show_likes');
 *
 * Note:
 * - Add new settings carefully and ensure database migration is updated accordingly.
 * - Consider casting these columns as boolean in the UserSetting model.
 */

return [
    'email_login_notification',
    'weekly_report',
    'show_likes',
    'show_shared',
    'show_saved',
    'show_email_in_profile',
];