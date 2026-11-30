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
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'restaurant' => [
        'whatsapp_number' => env('RESTAURANT_WHATSAPP_NUMBER', ''),
        'address' => env('RESTAURANT_ADDRESS', ''),
        'latitude' => is_numeric(env('RESTAURANT_LATITUDE'))
            ? (float) env('RESTAURANT_LATITUDE')
            : null,
        'longitude' => is_numeric(env('RESTAURANT_LONGITUDE'))
            ? (float) env('RESTAURANT_LONGITUDE')
            : null,
        'delivery_rate_per_km' => (float) env('RESTAURANT_DELIVERY_RATE_PER_KM', 1),
        'yape_qr_image' => env('YAPE_QR_IMAGE', 'images/yape-qr.png'),
        'yape_phone' => env('YAPE_PHONE', ''),
        'yape_recipient' => env('YAPE_RECIPIENT', ''),
    ],

];
