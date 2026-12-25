<?php

return [
    'currency' => env('ERP_CURRENCY', 'BDT'),
    'per_page' => (int) env('ERP_PER_PAGE', 15),
    'low_stock_threshold' => (int) env('ERP_LOW_STOCK_THRESHOLD', 5),
    'admin_email' => env('ADMIN_EMAIL', 'admin@gmail.com'),
    'admin_password' => env('ADMIN_PASSWORD'),
];
