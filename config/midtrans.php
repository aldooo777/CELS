<?php

return [
    'server_key' => env('MIDTRANS_SERVER_KEY'),
    // Key khusus dengan izin Read untuk GET Transaction Status (dapat berbeda dari Server Key checkout).
    'status_server_key' => env('MIDTRANS_STATUS_SERVER_KEY', env('MIDTRANS_SERVER_KEY')),
    'client_key' => env('MIDTRANS_CLIENT_KEY'),
    // Midtrans memisahkan Signature Secret Key dari Server Key pada pembaruan kredensial 2026.
    'signature_key' => env('MIDTRANS_SIGNATURE_KEY'),
    'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
    'plans' => [
        'semester' => ['label' => 'Premium Semester', 'amount' => 500000, 'months' => 6],
        'tahunan' => ['label' => 'Premium Tahunan', 'amount' => 1000000, 'months' => 12],
    ],
];
