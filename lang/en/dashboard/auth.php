<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Dashboard Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'throttle' => 'Too many login attempts. Please try again in :seconds seconds.',
    'code_incorrect' => 'The verification code you entered is incorrect.',
    'code_expired' => 'The verification code has expired. Please request a new one.',

    'email-verification' => [
        'title' => 'Verify Your Email Address',
        'description' => 'To complete your registration, enter the 6-digit code sent to <span class="fw-bold">:email</span>.',
        'not_received' => 'If you do not receive the code!',
        'expire_note' => 'Please note that this code remains valid for 15 minutes'
    ],

    'reset-password-email-form' => [
        'title' => 'Enter your email to reset your password',
        'email_label' => 'Email address',
        'email_placeholder' => 'E-mail',
        'email_hint' => "We'll never share your email with anyone else."
    ],

    'reset-password-form' => [
        'title' => 'Create Your New Password',
        'password_label' => 'Password',
        'confirm_password_label' => 'Confirm Password',
        'password_placeholder' => '*********'
    ],

    'password-reset' => [
        'title' => 'Password Reset Verification',
        'description' => 'To reset your password, enter the 6-digit code we just sent to <span class="fw-bold">:email</span>.',
        'not_received' => 'If you do not receive the code!',
        'note' => 'Please note that this code remains valid for 15 minutes'
    ],

    'signin' => [
        'title' => 'Sign in to the Admin Panel',
        'email_label' => 'Email address',
        'email_placeholder' => 'E-mail',
        'password_label' => 'Password',
        'password_placeholder' => '*********',
        'remember_me' => 'Remember Me',
        'no_account' => 'Don\'t have an account? <a href=":url"><u>Sign up</u></a>',
        'dashboard-limit' => 'Too many login attempts. Dashboard access suspended for 20 minutes'
    ],

    'signup' => [
        'title' => 'Sign Up to Manage the System',
        'first_name_label' => 'First Name',
        'first_name_placeholder' => 'First Name',
        'last_name_label' => 'Last Name',
        'last_name_placeholder' => 'Last Name',
        'email_label' => 'Email address',
        'email_placeholder' => 'E-mail',
        'email_help' => "We'll never share your email with anyone else.",
        'password_label' => 'Password',
        'confirm_password_label' => 'Confirm Password',
        'password_placeholder' => '*********',
        'remember_me' => 'Remember me',
        'have_account' => 'Have an account? <a href=":url"><u>Sign in</u></a>'
    ],
];