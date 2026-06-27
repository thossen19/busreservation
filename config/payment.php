<?php
return [
    'gateways' => [
        'bkash' => [
            'name' => 'bKash',
            'merchant_number' => env('BKASH_MERCHANT_NUMBER', ''),
            'api_key' => env('BKASH_API_KEY', ''),
            'api_secret' => env('BKASH_API_SECRET', ''),
            'username' => env('BKASH_USERNAME', ''),
            'password' => env('BKASH_PASSWORD', ''),
            'test_mode' => env('BKASH_TEST_MODE', true),
        ],
        'nagad' => [
            'name' => 'Nagad',
            'merchant_number' => env('NAGAD_MERCHANT_NUMBER', ''),
            'api_key' => env('NAGAD_API_KEY', ''),
            'api_secret' => env('NAGAD_API_SECRET', ''),
            'test_mode' => env('NAGAD_TEST_MODE', true),
        ],
        'rocket' => [
            'name' => 'Rocket',
            'merchant_number' => env('ROCKET_MERCHANT_NUMBER', ''),
            'api_key' => env('ROCKET_API_KEY', ''),
            'test_mode' => env('ROCKET_TEST_MODE', true),
        ],
        'sslcommerz' => [
            'name' => 'SSLCommerz',
            'store_id' => env('SSLC_STORE_ID', ''),
            'store_password' => env('SSLC_STORE_PASSWORD', ''),
            'test_mode' => env('SSLC_TEST_MODE', true),
        ],
        'payoneer' => [
            'name' => 'Payoneer',
            'client_id' => env('PAYONEER_CLIENT_ID', ''),
            'client_secret' => env('PAYONEER_CLIENT_SECRET', ''),
            'test_mode' => env('PAYONEER_TEST_MODE', true),
        ],
        'paypal' => [
            'name' => 'PayPal',
            'client_id' => env('PAYPAL_CLIENT_ID', ''),
            'client_secret' => env('PAYPAL_CLIENT_SECRET', ''),
            'test_mode' => env('PAYPAL_TEST_MODE', true),
        ],
    ],

    'currency' => env('PAYMENT_CURRENCY', 'BDT'),
    'webhook_secret' => env('PAYMENT_WEBHOOK_SECRET', ''),
];