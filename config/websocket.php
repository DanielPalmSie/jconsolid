<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Reverb Application Credentials
    |--------------------------------------------------------------------------
    |
    | These values are used to authenticate with the Reverb websocket server.
    |
    */
    'app_id'     => env('REVERB_APP_ID',     ''),
    'app_key'    => env('REVERB_APP_KEY',    ''),
    'app_secret' => env('REVERB_APP_SECRET', ''),

    /*
    |--------------------------------------------------------------------------
    | Connection & Message Settings
    |--------------------------------------------------------------------------
    |
    | Adjust websocket ping intervals, activity timeouts, allowed origins, and
    | maximum message size.
    |
    */

    'ping_interval'    => env('REVERB_PING_INTERVAL',    60),
    'activity_timeout' => env('REVERB_ACTIVITY_TIMEOUT', 30),
    'allowed_origins'  => env('REVERB_ALLOWED_ORIGINS',  ['*']),
    'max_message_size' => env('REVERB_MAX_MESSAGE_SIZE', 10000),

    /*
    |--------------------------------------------------------------------------
    | Redis Configuration for Reverb
    |--------------------------------------------------------------------------
    |
    | Redis connection settings used by Reverb for pub/sub and state
    | management.
    |
    */

    'redis' => [
        'connection'         => env('REVERB_REDIS_CONNECTION', 'reverb'),
        'host'               => env('REVERB_REDIS_HOST',       '127.0.0.1'),
        'password'           => env('REVERB_REDIS_PASSWORD',   null),
        'port'               => env('REVERB_REDIS_PORT',       6379),
        'database'           => env('REVERB_REDIS_DB',         0),
        'prefix'             => '',
        'read_write_timeout' => 0,
    ],
];
