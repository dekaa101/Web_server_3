<?php

return [
    'default' => env('BROADCAST_CONNECTION', 'pusher'),

    'connections' => [
        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER', 'eu'),
                'useTLS' => true,
            ],
            'client_options' => [
                'verify' => env('PUSHER_USE_WINDOWS_CA', false)
                    ? storage_path('app/private/pusher-ca.pem')
                    : true,
            ],
        ],
        'log' => ['driver' => 'log'],
    ],
];
