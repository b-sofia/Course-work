<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Сторонние сервисы
    |--------------------------------------------------------------------------
    |
    | Этот файл предназначен для хранения учётных данных для сторонних сервисов,
    | таких как Mailgun, Postmark, AWS и других. Этот файл предоставляет
    | стандартное расположение для такого типа информации, позволяя пакетам
    | иметь общепринятый файл для поиска различных сервисных учётных данных.
    |
    */

    'mailgun' => [
        'domain' => env('MAILGUN_DOMAIN'),
        'secret' => env('MAILGUN_SECRET'),
        'endpoint' => env('MAILGUN_ENDPOINT', 'api.mailgun.net'),
        'scheme' => 'https',
    ],

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

];
