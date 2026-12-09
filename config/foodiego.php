<?php

return [
    'name' => env('APP_NAME', 'FoodieGo'),

    'currency' => 'PHP',

    'currency_symbol' => '₱',

    'delivery_fee' => (float) env('FOODIEGO_DELIVERY_FEE', 49),

    'support_email' => env('FOODIEGO_SUPPORT_EMAIL', 'support@foodiego.test'),
];
