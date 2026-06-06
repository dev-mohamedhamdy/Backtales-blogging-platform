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
        'expire_note' => 'Please note that this code remains valid for 30 minutes',
        'submit_btn' => 'Submit'
    ],

    'reset-password-email-form' => [
        'title' => 'Please enter your email address so we can help you.',
        'email_label' => 'Email address',
        'email_placeholder' => 'Enter you\'r email address',
        'email_hint' => "We'll never share your email with anyone else.",
        'submit_btn' => 'Submit'
    ],

    'reset-password-form' => [
        'title' => 'Create a New Password',
        'password_label' => 'New Password',
        'confirm_password_label' => 'Confirm New Password',
        'password_placeholder' => 'Enter you\'r password',
        'confirm_password_placeholder'  => 'Confirm you\'r password',
        'submit_btn' => 'Submit'
    ],

    'password-reset' => [
        'title' => 'Reset Your Password',
        'description' => 'To continue, please enter the 6-digit verification code we sent to <span class="fw-bold">:email</span>.',
        'not_received' => 'Didn’t receive the code?',
        'note' => 'This verification code is valid for 30 minutes only.',
        'submit_btn' => 'Submit'
    ],

    'signin' => [
        'sign_in_title'        => 'Sign In',
        'sign_in_desc'         => 'Login to your account to access your dashboard, settings, and personalized experience.',
        'sign_in_heading'      => 'Sign in to your account',
        'email_address'        => 'Email address',
        'email_placeholder'    => 'E-mail',
        'password'             => 'Password',
        'password_placeholder' => 'Enter you\'r password',
        'keep_signed_in'       => 'Keep me signed in',
        'forgot_password'      => 'Forgot your password?',
        'sign_in_btn'          => 'Sign me in',
        'no_account'           => "Don't have an account?",
        'sign_up_link'         => 'Sign up',
        'social_sign_in'       => 'Sign in with your social network for quick access',
        'facebook_sign_in'     => 'Sign in with Facebook',
        'google_sign_in'       => 'Sign in with Google',
        'web-limit'            => 'Too many sign-in attempts. Please try again in 10 minutes.'
    ],

    'signup' => [
        'sign_up_title'                 => 'Create Your Account',
        'sign_up_desc'                  => 'Join us today! Sign up for a new account to explore our features and get started.',
        'sign_up_heading'               => 'Sign up to get started',
        'first_name'                    => 'First name',
        'first_name_placeholder'        => 'your first name',
        'last_name'                     => 'Last name (optional)',
        'last_name_placeholder'         => 'your last name',
        'email_help'                    => "We'll never share your email with anyone else.",
        'email_address'                 => 'Email address',
        'email_placeholder'             => 'Enter you\'r email',
        'password'                      => 'Password',
        'password_placeholder'          => 'Enter you\'r password',
        'confirm_password_placeholder'  => 'Confirm you\'r password',
        'confirm_password'              => 'Confirm Password',
        'remember_me'                   => 'Remember me',
        'sign_up_btn'                   => 'Sign me up',
        'have_account'                  => 'Have an account?',
        'sign_in_link'                  => 'Sign in',
        'social_sign_up'                => 'Sign up with your social network for quick access',
        'facebook_sign_up'              => 'Sign up with Facebook',
        'google_sign_up'                => 'Sign up with Google',
    ],

    'comments' => [
        'comment-auth' => 'You must be logged in to add a comment.',
        'regex' => 'The comment must contain text and cannot consist of numbers only.',
        'user-verified' => 'You must verify your email address before posting a comment.'
    ]
];