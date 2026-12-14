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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI') ?: env('APP_URL').'/auth/google/callback',
    ],

    'bakong' => [
        'token' => env('BAKONG_API_TOKEN'),
        'account_id' => env('BAKONG_ACCOUNT_ID'),
        'account_information' => env('BAKONG_ACCOUNT_INFORMATION'),
        'acquiring_bank' => env('BAKONG_ACQUIRING_BANK'),
        'merchant_name' => env('BAKONG_MERCHANT_NAME'),
        'currency' => env('BAKONG_CURRENCY', 'USD'),
        'static_khqr' => env('BAKONG_STATIC_KHQR'),
        'base_url' => env('BAKONG_API_URL', 'https://api-bakong.nbc.gov.kh/v1'),
    ],

];
