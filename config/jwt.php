<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Authentication Settings
    |--------------------------------------------------------------------------
    |
    | These options configure the JWT authentication system for the application.
    |
    */

    'public_key' => env('JWT_PUBLIC_KEY', null),

    'bypass' => env('JWT_BYPASS', false),
];
