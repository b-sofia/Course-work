<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Драйвер вещания по умолчанию
    |--------------------------------------------------------------------------
    |
    | Эта опция определяет драйвер вещания по умолчанию, который будет
    | использоваться фреймворком, когда событие нужно транслировать.
    | Вы можете установить любое из соединений, определённых в массиве "connections".
    |
    | Поддерживается: "pusher", "ably", "redis", "log", "null"
    |
    */

    'default' => env('BROADCAST_DRIVER', 'null'),

    /*
    |--------------------------------------------------------------------------
    | Соединения для вещания
    |--------------------------------------------------------------------------
    |
    | Здесь вы можете определить все соединения для вещания, которые будут
    | использоваться для трансляции событий в другие системы или через WebSockets.
    | Примеры каждого доступного типа соединения приведены внутри этого массива.
    |
    */

    'connections' => [

        'pusher' => [
            'driver' => 'pusher',
            'key' => env('PUSHER_APP_KEY'),
            'secret' => env('PUSHER_APP_SECRET'),
            'app_id' => env('PUSHER_APP_ID'),
            'options' => [
                'cluster' => env('PUSHER_APP_CLUSTER'),
                'host' => env('PUSHER_HOST') ?: 'api-'.env('PUSHER_APP_CLUSTER', 'mt1').'.pusher.com',
                'port' => env('PUSHER_PORT', 443),
                'scheme' => env('PUSHER_SCHEME', 'https'),
                'encrypted' => true,
                'useTLS' => env('PUSHER_SCHEME', 'https') === 'https',
            ],
            'client_options' => [
                // Опции клиента Guzzle: https://docs.guzzlephp.org/en/stable/request-options.html
            ],
        ],

        'ably' => [
            'driver' => 'ably',
            'key' => env('ABLY_KEY'),
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => 'default',
        ],

        'log' => [
            'driver' => 'log',
        ],

        'null' => [
            'driver' => 'null',
        ],

    ],

];