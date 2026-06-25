<?php

return [
    'default' => env('SESSION_DRIVER', 'file'),
    'drivers' => [
        'file' => [
            'driver' => 'file',
            'lifetime' => env('SESSION_LIFETIME', 120),
            'expire_on_close' => false,
            'encrypt' => false,
            'files' => storage_path('framework/sessions'),
            'connection' => null,
            'lottery' => [2, 100],
        ],
        'database' => [
            'driver' => 'database',
            'table' => 'sessions',
            'connection' => null,
            'lottery' => [2, 100],
        ],
    ],
    'expire_on_close' => false,
    'encrypt' => false,
    'http_only' => true,
    'same_site' => 'lax',
    'partitioned' => false,
];
