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

    // API key untuk client eksternal (ERPNext lokal) yang menarik data PO.
    'erpnext' => [
        'api_key' => env('ERPNEXT_API_KEY'),
    ],

    // API order eksternal yang ditarik halaman /documentation (login + refresh token).
    // Default menunjuk ke dummy API di app ini sendiri (/api/login, /api/orders, ...).
    'order_api' => [
        'base_url' => env('ORDER_API_BASE_URL') ?: rtrim(env('APP_URL', 'http://localhost'), '/') . '/api',
        'username' => env('ORDER_API_USERNAME', 'admin'),
        'password' => env('ORDER_API_PASSWORD', 'secret'),
        'timeout'  => (int) env('ORDER_API_TIMEOUT', 30),
        // Header Host kustom bila base_url berupa IP (mis. dari dalam Docker ke nginx host).
        'host_header' => env('ORDER_API_HOST_HEADER', ''),
    ],

    // Kredensial login dummy API (POST /api/login).
    'dummy_api' => [
        'username' => env('DUMMY_API_USERNAME', 'admin'),
        'password' => env('DUMMY_API_PASSWORD', 'secret'),
    ],

];
