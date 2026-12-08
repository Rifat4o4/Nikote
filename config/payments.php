<?php

return [
    'default' => env('PAYMENT_DEFAULT', 'sslcommerz'),

    'mock_enabled' => env('PAYMENT_MOCK_ENABLED', true),

    'commission_rate' => 0.10, // 10% platform commission

    'gateways' => [
        'bkash' => [
            'mode' => env('BKASH_MODE', 'sandbox'),
            'app_key' => env('BKASH_APP_KEY', ''),
            'app_secret' => env('BKASH_APP_SECRET', ''),
            'username' => env('BKASH_USERNAME', ''),
            'password' => env('BKASH_PASSWORD', ''),
            'base_url' => env('BKASH_MODE', 'sandbox') === 'live'
                ? 'https://tokenized.pay.bka.sh/v1.2.0-beta'
                : 'https://tokenized.sandbox.bka.sh/v1.2.0-beta',
            'timeout' => 30,
        ],

        'nagad' => [
            'mode' => env('NAGAD_MODE', 'sandbox'),
            'merchant_id' => env('NAGAD_MERCHANT_ID', ''),
            'merchant_number' => env('NAGAD_MERCHANT_NUMBER', ''),
            'pg_public_key' => env('NAGAD_PG_PUBLIC_KEY', ''),
            'merchant_private_key' => env('NAGAD_MERCHANT_PRIVATE_KEY', ''),
            'base_url' => env('NAGAD_MODE', 'sandbox') === 'live'
                ? 'https://api.mynagad.com/api/dfs'
                : 'http://sandbox.mynagad.com:10080/remote-payment-gateway-1.0/api/dfs',
        ],

        'sslcommerz' => [
            'sandbox' => env('SSLCZ_SANDBOX', true),
            'store_id' => env('SSLCZ_STORE_ID', ''),
            'store_password' => env('SSLCZ_STORE_PASSWORD', ''),
            'base_url' => env('SSLCZ_SANDBOX', true)
                ? 'https://sandbox.sslcommerz.com'
                : 'https://securepay.sslcommerz.com',
        ],

        'mock' => [
            'delay_ms' => 0,
        ],
    ],
];
