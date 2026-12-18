<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Resend, Postmark, AWS, and more. This file provides the de facto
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

    'onfon' => [
        'url' => env('ONFON_API_URL', 'https://api.onfonmedia.co.ke/v1/sms/SendBulkSMS'),
        'sender_id' => env('ONFON_SENDER_ID'),
        'api_key' => env('ONFON_API_KEY'),
        'client_id' => env('ONFON_CLIENT_ID'),
        'access_key' => env('ONFON_ACCESS_KEY'),
    ],

    'grouping' => [
    'url' => env('GROUPING_API_URL', 'https://grouping-api.nuseta.co.ke'),
    'api_key' => env('GROUPING_API_KEY'),
    'timeout' => 30,
],


];
