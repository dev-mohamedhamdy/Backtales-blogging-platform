<?php

/*
|--------------------------------------------------------------------------
| Admin, Category, Post & Settings Notification Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used to provide feedback messages
| throughout the dashboard. They include notifications for CRUD actions
| on admins, categories, posts, and page settings (about, contact, home, web).
| Customize these messages to better match your application's UI and tone.
|
*/

return [
    'create-admin' => [
        'creation_failed_title' => 'Admin Creation Failed',
        'creation_failed_message' => 'The admin account could not be created. Please try again.',
        'created_title' => 'Admin Created',
        'created_message' => 'The admin account has been created successfully.'
    ],

    'update-admin' => [
        'access_denied_title' => 'Access Denied',
        'access_denied_message' => 'You are not authorized to edit this admin.',
        'permission_denied_title' => 'Permission Denied',
        'permission_denied_message' => 'Sensitive admin data can only be updated by the system owner.',
        'action_blocked_title' => 'Action Blocked',
        'action_blocked_message' => 'Owners cannot modify their own role. You may assign ownership to another admin instead.',
        'updated_title' => 'Admin Updated',
        'updated_message' => 'The admin account has been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'The admin account could not be updated. Please try again.' 
    ],

    'delete-admin' => [
        'permission_denied_title' => 'Permission Denied',
        'permission_denied_message' => 'Only the owner can delete an admin.',
        'not_found_title' => 'Admin Not Found',
        'not_found_message' => 'The specified admin does not exist.',
        'action_blocked_title' => 'Action Blocked',
        'action_blocked_message' => 'You cannot delete the owner account.',
        'deleted_title' => 'Admin Deleted',
        'deleted_message' => 'The admin account has been deleted successfully.'
    ],

    'admin-management' => [
        'permission_denied_title' => 'Permission Denied',
        'permission_denied_message' => 'Only the owner can update an admin status.',
        'not_found_title' => 'Admin Not Found',
        'not_found_message' => 'The admin you are trying to manage does not exist.',
        'request_approved_title' => 'Request Approved',
        'request_approved_message' => 'The admin request has been approved and role set to writer.',
        'admin_deleted_title' => 'Admin Deleted',
        'admin_deleted_message' => 'The admin request has been rejected and the admin has been deleted.'
    ],

    'admin-profile' => [
        'updated_title' => 'Profile Updated',
        'updated_message' => 'Your profile updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'There was an error updating your profile. Try again later.',
        'info_updated_title' => 'Information Updated',
        'info_updated_message' => 'Your personal information has been updated successfully.',
        'info_update_failed_message' => 'Unable to update your personal information. Please try again later.',
        'social_updated_title' => 'Social Links Updated',
        'social_updated_message' => 'Your social media links have been updated successfully.',
        'social_update_failed_message' => 'Unable to update your social media links. Please try again later.',
        'password_updated_title' => 'Password Updated',
        'password_updated_message' => 'Your password has been updated successfully.',
        'operation_failed_title' => 'Operation Failed',
        'operation_failed_message' => 'Something went wrong while processing your request. Please try again.'
    ],

    'create-category' => [
        'created_title' => 'Category Created',
        'created_message' => 'The category has been created successfully.',
        'creation_failed_title' => 'Creation Failed',
        'creation_failed_message' => 'The category could not be created. Please try again.'
    ],

    'update-category' => [
        'updated_title' => 'Category Updated',
        'updated_message' => 'The category has been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'The category could not be updated. Please try again.',
        'default_other_name_message' => 'You cannot edit the default category name other.'
    ],

    'delete-category' => [
        'deleted_title' => 'Category Deleted',
        'deleted_message' => 'The category has been deleted successfully.',
        'action_blocked_title' => 'Action Blocked',
        'action_blocked_message' => 'You cannot delete this category.'   
    ],

    'create-post' => [
        'created_title' => 'Post Created',
        'created_message' => 'The post has been created successfully.',
        'creation_failed_title' => 'Creation Failed',
        'creation_failed_message' => 'The post could not be created. Please try again.'
    ],

    'update-post' => [
        'updated_title' => 'Post Updated',
        'updated_message' => 'The post has been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'The post could not be updated.'
    ],

    'delete-post' => [
        'deleted_title' => 'Post Deleted',
        'deleted_message' => 'The post has been deleted successfully.'
    ],

    'about-setting' => [
        'settings_updated_title' => 'Settings Updated',
        'settings_updated_message' => 'About page settings have been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'Failed to update about page settings. Please try again.'
    ],

    'contact-setting' => [
        'settings_updated_title' => 'Settings Updated',
        'settings_updated_message' => 'Contact page settings have been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'Failed to update contact page settings. Please try again.'
    ],

    'home-setting' => [
        'settings_updated_title' => 'Settings Updated',
        'settings_updated_message' => 'Home page settings have been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'Failed to update home page settings. Please try again.'
    ],

    'web-setting' => [
        'settings_updated_title' => 'Settings Updated',
        'settings_updated_message' => 'Home page settings have been updated successfully.',
        'update_failed_title' => 'Update Failed',
        'update_failed_message' => 'Failed to update home page settings. Please try again.'
    ]
];