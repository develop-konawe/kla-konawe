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

    'berita' => [
        'base_url' => env('BERITA_BASE_URL', 'https://berita.konawekab.go.id/api/v1'),
        'api_key' => env('BERITA_API_KEY', '418595a9a453178dbdc3ea13af01789324f967e9cd60069e624de8b92003a613'),
        'timeout' => (int) env('BERITA_TIMEOUT', 15),
        'verify_ssl' => (bool) env('BERITA_VERIFY_SSL', true),
    ],

    'orpeg' => [
        'base_url' => env('ORPEG_BASE_URL', 'https://orpeg.konawekab.go.id/api/v1'),
        'username' => env('ORPEG_USERNAME', 'kominfo'),
        'password' => env('ORPEG_PASSWORD', 'bersahaja2030'),
        'timeout' => (int) env('ORPEG_TIMEOUT', 15),
    ],

    'lapor' => [
        'url' => env('LAPOR_PENGADUAN_URL', 'https://lapor.konawekab.go.id/lapor?kategori_id=10'),
    ],

];
