<?php

return [
    'name' => env('APP_NAME', 'FoodieGo'),

    'currency' => 'PHP',

    'currency_symbol' => '₱',

    'delivery_fee' => (float) env('FOODIEGO_DELIVERY_FEE', 49),

    'support_email' => env('FOODIEGO_SUPPORT_EMAIL', 'support@foodiego.test'),

    'contact_phone' => env('FOODIEGO_CONTACT_PHONE', '09196072611'),

    'contact_address' => env('FOODIEGO_CONTACT_ADDRESS', 'Bulacao, Cebu City'),

    'gcash_number' => env('FOODIEGO_GCASH_NUMBER', '09196072611'),

    'gcash_name' => env('FOODIEGO_GCASH_NAME', 'FoodieGo Restaurant'),
];
