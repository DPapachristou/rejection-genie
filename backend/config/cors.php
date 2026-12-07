<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Cross-Origin Resource Sharing (CORS) Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure your settings for cross-origin resource sharing
    | or "CORS". This determines what cross-origin operations may execute
    | in web browsers. You are free to adjust these settings as needed.
    |
    | To learn more: https://developer.mozilla.org/en-US/docs/Web/HTTP/CORS
    |
    */

    'paths' => ['api/*'],

    'allowed_methods' => ['*'],

    // The frontend's origin(s), from CORS_ALLOWED_ORIGINS: comma-separated, scheme and host (and port),
    // trailing slashes removed, e.g. "https://example.com,https://www.example.com". A "*" entry is dropped:
    // a wildcard would let any site call the API from its visitors' browsers.
    'allowed_origins' => array_values(array_filter(
        array_map(fn (string $origin) => rtrim(trim($origin), '/'), explode(',', (string) env('CORS_ALLOWED_ORIGINS', 'http://localhost:3000'))),
        fn (string $origin) => $origin !== '' && $origin !== '*',
    )),

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];
