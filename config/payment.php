<?php

return [
    'credo' => [
        'demo_api_url' => env('CREDO_DEMO'),
        'demo_public_api_key' => env('CREDO_DEMO_PUBLIC_KEY'),
        'demo_secret_api_key' => env('CREDO_DEMO_SECRET_KEY'),
        'api_url' => env('CREDO_LIVE'),
        'public_api_key' => env('CREDO_LIVE_PUBLIC_KEY'),
        'secret_api_key' => env('CREDO_LIVE_SECRET_KEY'),
    ],
];