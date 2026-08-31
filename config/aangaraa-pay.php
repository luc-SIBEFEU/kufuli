<?php

// Publié automatiquement par "php artisan vendor:publish --tag=aangaraa-pay"
// après "composer require zaz-aangaraa/pay". Conservé ici à titre de référence.

return [
    'api_url' => env('AANGARAA_PAY_API_URL'),
    'app_key' => env('AANGARAA_PAY_APP_KEY'),

    'mtn' => [
        'callback_url' => env('MTN_CALLBACK_URL'),
        'notify_url' => env('MTN_NOTIFY_URL'),
    ],

    'orange' => [
        'callback_url' => env('ORANGE_CALLBACK_URL'),
        'notify_url' => env('ORANGE_NOTIFY_URL'),
    ],
];