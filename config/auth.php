<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Authentication Defaults
    |--------------------------------------------------------------------------
    */

    'defaults' => [
        'guard' => env('AUTH_GUARD', 'web'),
        'passwords' => env('AUTH_PASSWORD_BROKER', 'users'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication Guards
    |--------------------------------------------------------------------------
    */

    'guards' => [
        'web' => [
            'driver' => 'session',
            'provider' => 'users',
        ],

        'guru' => [
            'driver' => 'session',
            'provider' => 'gurus',
        ],

        'siswa' => [
            'driver' => 'session',
            'provider' => 'siswas',
        ],
        
    'wali_kelas' => [
        'driver' => 'session',
        'provider' => 'wali_kelas_provider',
    ],
],

    /*
    |--------------------------------------------------------------------------
    | User Providers
    |--------------------------------------------------------------------------
    */

    'providers' => [
        'users' => [
            'driver' => 'eloquent',
            'model' => env('AUTH_MODEL', App\Models\User::class),
        ],

        'gurus' => [
            'driver' => 'eloquent',
            'model' => App\Models\GuruBK::class,
        ],

        'siswas' => [
            'driver' => 'eloquent',
            'model' => App\Models\data_siswa::class,
        ],
        'wali_kelas_provider' => [
        'driver' => 'eloquent',
        'model' => App\Models\wali_kelas::class,
    ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Resetting Passwords
    |--------------------------------------------------------------------------
    */

    'passwords' => [
        'users' => [
            'provider' => 'users',
            'table' => env('AUTH_PASSWORD_RESET_TOKEN_TABLE', 'password_reset_tokens'),
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Password Confirmation Timeout
    |--------------------------------------------------------------------------
    */

    'password_timeout' => env('AUTH_PASSWORD_TIMEOUT', 10800),

];