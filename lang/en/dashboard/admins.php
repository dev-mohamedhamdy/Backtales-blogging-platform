<?php

/*
|--------------------------------------------------------------------------
| Admin Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used across the dashboard for admin
| management, profiles, requests, and settings. They are organized by
| sections such as roles, general info, profile details, requests, and
| forms to provide consistent text throughout the admin interface.
|
*/

return [
    'admin-roles' => [
        'owner' => 'Owner',
        'admin' => 'Administrator',
        'writer' => 'Author',
        'request' => 'Request',
        'owner-title' => ' of the Back Tales blog',
        'admin-writer-title' => ' at the Back Tales blog',
        'request-title' => ' in progress'
    ],

    'admin-general' => [
        'by' => 'by ',
        'admin' => 'Admin',
        'email' => 'Email',
        'action' => 'Action'
    ],

    'admin-details' => [
        'follow' => ' Follow',
        'posts' => ' Posts',
        'full-name' => 'Full Name:',
        'email-id' => 'Email ID:',
        'state' => 'State:',
        'date' => 'Joining Date:',
        'description' => 'Description:',
        'popular-blog' => 'Popular posts this month',
        'views' => ' Views',
        'recent-comments' => 'Recent comments',
        'monthly-earning' => 'Monthly earning analytics',
        'post_views' => 'Post Views'
    ],

    'admin-list' => [
        'title' => 'Admins list',
        'search_placeholder' => 'Search',
        'search_aria' => 'Search',
        'join_date' => 'Join date',
        'role' => 'Role',
        'status' => 'Status',
        'active' => 'Active',
        'suspended' => 'Suspended', 
        'edit' => 'Edit', 
        'delete' => 'Delete', 
        'no_admin_found' => 'There is no admin with this information.',
        'delete_message' => 'Are you sure you want to delete admin',
        'delete_header' => 'Delete admin',
        'delete_btn' => 'Delete'
    ],

    'admin-loading-request' => [
        'title' => 'I received your request',
        'content' => 'The owner will review your request as soon as possible. Have a nice day.'
    ],

    'admin-profile-settings' => [
        'profile_title' => 'Profile',
        'profile_picture' => 'Profile picture',
        'avatar_alt' => 'avatar',
        'delete_avatar' => 'Delete',
        'full_name' => 'Full name',
        'first_name' => 'First name',
        'last_name' => 'Last name',
        'description' => 'Description',
        'description_hint' => 'Brief description for your profile.',
        'gender' => 'Gender',
        'male' => 'Male',
        'female' => 'Female',
        'personal_info_title' => 'Personal information',
        'email' => 'Email',
        'address' => 'Address',
        'state' => 'State',
        'social_links_title' => 'Social links',
        'facebook' => 'Facebook',
        'linkedin' => 'Linkedin',
        'twitter' => 'Twitter',
        'update_password_title' => 'Update password',
        'current_password' => 'Current password',
        'current_password_placeholder' => 'Your current password',
        'new_password' => 'New password',
        'new_password_placeholder' => 'New password',
        'confirm_password' => 'Confirm new password',
        'confirm_password_placeholder' => 'Confirm the password',
        'notifications_title' => 'Notifications',
        'notifications_description' => 'Choose type of notifications you want to receive',
        'daily_activity' => 'Daily Activity Summary',
        'weekly_report' => 'Weekly report',
        'password_change_alert' => 'Password change alert',
        'failed_login_attempts' => 'Failed login attempts',
        'login_alert' => 'Login alert',
        'account_created' => 'This account was created on :date',
        'settings_title' => 'Setting',
        'settings_description' => 'Choose type of Settings you want to receive',
        'show_email' => 'Show email in profile',
        'show_followers_count' => 'Show the number of followers on the profile',
        'show_articles_count' => 'Show the number of articles you have written'
    ],

    'admin-profile' => [
        'latest_from' => 'The Latest from'
    ],

    'admin-requests' => [
        'title' => 'Admins Requests',
        'search_placeholder' => 'Search',
        'search_aria' => 'Search',
        'apply_date' => 'Apply date',
        'accept_message' => 'Are you sure you added admin',
        'accept_header' => 'Accept admin',
        'reject_message' => "Are you sure you're rejecting admin",
        'reject_header' => 'Reject admin',
        'no_admin' => 'No administraitive requests yet'
    ],

    'admin-suspended' => [
        'title' => 'Your account is suspended',
        'content' => 'Your account has been suspended by the owner. You cannot perform any activities at this time. You can contact the owner to reactivate your account.'
    ],

    'admin-verify-owner' => [
        'title' => 'Verify Owner Access',
        'description' => 'To verify that the request comes from the owner, please enter the password.',
        'password_label' => 'Password',
        'password_placeholder' => '*********'
    ],

    'create-admin' => [
        'title' => 'Register a New Administrator'
    ],

    'update-admin' => [
        'title' => 'Manage Administrator',
        'ownership_alert' => 'You are about to lose your ownership of this site and grant the owner role to :name.'
    ],

    'admin-form' => [
        'first_name' => 'First name',
        'first_name_placeholder' => 'First name',
        'last_name' => 'Last name',
        'last_name_placeholder' => 'Last name',
        'email' => 'Email',
        'email_placeholder' => 'example@gmail.com',
        'password' => 'Password',
        'password_placeholder' => '*********',
        'confirm_password' => 'Confirm Password',
        'confirm_password_placeholder' => '*********',
        'role' => 'Role',
        'gender' => 'Gender',
        'gender_male' => 'Male',
        'gender_female' => 'Female',
        'show_in_team' => 'Display as part of the team'
    ]
];
?>