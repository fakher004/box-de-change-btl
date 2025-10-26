<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // Configuration pour l'API OFS (pour plus tard)
    'ofs' => [
        'base_url' => env('OFS_API_URL', 'http://localhost:8080/api/ofs'),
        'token' => env('OFS_API_TOKEN'),
        'timeout' => env('OFS_API_TIMEOUT', 10),
    ],

    // Configuration pour l'API de taux de change temporaire
    'exchange_rate' => [
        'api_url' => env('EXCHANGE_RATE_API_URL', 'https://api.exchangerate-api.com/v4/latest/TND'),
        'cache_duration' => env('EXCHANGE_RATE_CACHE_DURATION', 1800), // 30 minutes
    ],

];
