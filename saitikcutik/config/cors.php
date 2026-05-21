<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Конфигурация CORS (Cross-Origin Resource Sharing)
    |--------------------------------------------------------------------------
    |
    | Здесь вы можете настроить параметры для обмена ресурсами между разными
    | источниками или "CORS". Это определяет, какие кросс-доменные операции
    | могут выполняться в веб-браузерах. Вы можете свободно изменять эти
    | настройки по мере необходимости.
    |
    | Чтобы узнать больше: https://developer.mozilla.org/ru/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['*'],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
