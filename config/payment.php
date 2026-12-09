<?php

return [
    /*
     | Which gateway takes card payments:
     |   fake   – a local test page with "Pay" / "Decline" buttons (never in production)
     |   ameria – Ameriabank vPOS (needs a contract and credentials from the bank)
     */
    'gateway' => env('PAYMENT_GATEWAY', 'fake'),

    'ameria' => [
        'test_mode' => env('AMERIA_TEST_MODE', true),
        'client_id' => env('AMERIA_CLIENT_ID'),
        'username' => env('AMERIA_USERNAME'),
        'password' => env('AMERIA_PASSWORD'),
        'live_url' => 'https://services.ameriabank.am/VPOS',
        'test_url' => 'https://servicestest.ameriabank.am/VPOS',
        // In test mode the bank only accepts this amount (AMD)
        'test_amount' => (int) env('AMERIA_TEST_AMOUNT', 10),
        // First order number we send; the bank may give a fixed test range
        'order_id_start' => (int) env('AMERIA_ORDER_ID_START', 1000000),
        // ISO 4217 numeric code of AMD
        'currency' => '051',
    ],
];
