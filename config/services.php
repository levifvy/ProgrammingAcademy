<?php

return [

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

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', '/auth/google/callback'),
    ],

    'github' => [
        'client_id' => env('GITHUB_CLIENT_ID'),
        'client_secret' => env('GITHUB_CLIENT_SECRET'),
        'redirect' => env('GITHUB_REDIRECT_URI', '/auth/github/callback'),
    ],

    'stripe' => [
        'mode' => env('STRIPE_MODE', 'simulator'),
        'key' => env('STRIPE_KEY', 'pk_test_tensorSimulator51MockKey'),
        'secret' => env('STRIPE_SECRET', 'sk_test_tensorSimulator51MockSecret'),
        'webhook_secret' => env('STRIPE_WEBHOOK_SECRET', 'whsec_tensor_simulator_secret_2026'),
        'api_base' => env('STRIPE_API_BASE', 'http://127.0.0.1:12111'),
        'currency' => env('STRIPE_CURRENCY', 'eur'),
    ],

];
