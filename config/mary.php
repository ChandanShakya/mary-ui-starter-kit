<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Mary UI Starter Kit Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains configuration options for the Mary UI Starter Kit template.
    | These values can be customized per project using environment variables.
    |
    */

    // Brand configuration
    'brand' => [
        'name' => env('MARY_BRAND_NAME', 'Mary UI Starter Kit'),
        'logo' => env('MARY_BRAND_LOGO', '/empty-user.jpg'),
    ],

    // Theme configuration
    'theme' => [
        'name' => env('MARY_THEME', 'dreamscape'), // daisyui themes: hobby, dark, light, etc.
        'navbar_class' => env('MARY_NAVBAR_CLASS', 'bg-base-100 shadow-sm'),
    ],

    // Default user credentials
    'default_users' => [
        'admin' => [
            'name' => env('MARY_DEFAULT_ADMIN_NAME', 'Admin User'),
            'email' => env('MARY_DEFAULT_ADMIN_EMAIL', 'admin@example.com'),
            'password' => env('MARY_DEFAULT_PASSWORD', 'password'),
        ],
        'user' => [
            'name' => env('MARY_DEFAULT_USER_NAME', 'Regular User'),
            'email' => env('MARY_DEFAULT_USER_EMAIL', 'user@example.com'),
            'password' => env('MARY_DEFAULT_PASSWORD', 'password'),
        ],
    ],

    // Default role names
    'roles' => [
        'admin' => env('MARY_DEFAULT_ADMIN_ROLE', 'admin'),
        'user' => env('MARY_DEFAULT_USER_ROLE', 'user'),
    ],

    // Feature flags
    'features' => [
        'email_verification' => env('MARY_EMAIL_VERIFICATION', true),
        'admin_panel' => env('MARY_ADMIN_PANEL', true),
    ],
];