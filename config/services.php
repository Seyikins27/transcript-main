<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],

     ],

     'google' => [
        'client_id'     => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect'      => '/auth/google/callback',
     ],

    'bucomms' => [
        'enabled' => filter_var(env('BUCOMMS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
        'base_url' => env('BUCOMMS_URL', env('BUCOMMS_API')),
        'auth_url' => env('BUCOMMS_AUTH_API'),
        'email' => env('BUCOMMS_EMAIL', env('API_EMAIL')),
        'password' => env('BUCOMMS_PASSWORD', env('API_PASSWORD')),
        'device_name' => env('BUCOMMS_DEVICE_NAME', 'transcript-portal'),
        'office_position_id' => env('BUCOMMS_OFFICE_POSITION_ID'),
        'memo_template_id' => env('BUCOMMS_MEMO_TEMPLATE_ID'),
        'default_to' => env('BUCOMMS_DEFAULT_TO'),
        'priority' => env('BUCOMMS_PRIORITY', 'normal'),
        'timeout' => (int) env('BUCOMMS_TIMEOUT', 15),
        'status_cache_ttl' => (int) env('BUCOMMS_STATUS_CACHE_TTL', 30),
    ],

    'webpush' => [
        'vapid_public_key' => env('VAPID_PUBLIC_KEY'),
        'vapid_private_key' => env('VAPID_PRIVATE_KEY'),
        'vapid_subject' => env('VAPID_SUBJECT', env('APP_URL', 'mailto:info@babcock.edu.ng')),
    ],

];
