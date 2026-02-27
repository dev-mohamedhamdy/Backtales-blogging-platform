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
        'description' => 'To start using this account and access all features, please enter the 6-digit code sent to <span class="fw-bold">:email</span>.',
        'not_received' => 'If you do not receive the code!',
        'expire_note' => 'Please note that this code remains valid for 30 minutes'
    ],

    'reset-password-email-form' => [
        'title' => 'Please enter your email address so we can help you reset your password.',
        'email_label' => 'Email address',
        'email_placeholder' => 'E-mail',
        'email_hint' => "We'll never share your email with anyone else."
    ],

    'reset-password-form' => [
        'title' => 'Create a New Password',
        'password_label' => 'New Password',
        'confirm_password_label' => 'Confirm New Password',
        'password_placeholder' => '*********'
    ],

    'password-reset' => [
        'title' => 'Reset Your Password',
        'description' => 'To continue, please enter the 6-digit verification code we sent to <span class="fw-bold">:email</span>.',
        'not_received' => 'Didn’t receive the code?',
        'note' => 'This verification code is valid for 30 minutes only.',
    ],

    'signin' => [
        'title' => 'Sign in to the Admin Panel',
        'email_label' => 'Email address',
        'email_placeholder' => 'E-mail',
        'password_label' => 'Password',
        'password_placeholder' => '*********',
        'remember_me' => 'Remember Me',
        'no_account' => 'Don\'t have an account? <a href=":url"><u>Sign up</u></a>'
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

    'comments' => [
        'comment-auth' => 'You must be logged in to add a comment.',
        'regex' => 'The comment must contain text and cannot consist of numbers only.',
        'user-verified' => 'You must verify your email address before posting a comment.'
    ]
];