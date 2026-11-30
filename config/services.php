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

    // Jordan e-invoicing system (JoFotara / ISTD)
    'jofotara' => [
        'api_url' => env('JOFOTARA_API_URL', 'https://backend.jofotara.gov.jo/core/invoices/'),
        'client_id' => env('JOFOTARA_CLIENT_ID'),
        'secret_key' => env('JOFOTARA_SECRET_KEY'),
        'tax_number' => env('JOFOTARA_TAX_NUMBER'),
        'income_source_sequence' => env('JOFOTARA_INCOME_SOURCE_SEQUENCE'),
        'seller_name' => env('JOFOTARA_SELLER_NAME', env('APP_NAME')),
    ],

];
