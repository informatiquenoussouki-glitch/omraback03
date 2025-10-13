<?php

return [

    'paths' => [
        'api/*',       // ✅ nos routes API
        'login',       // ✅ login
        'logout',      // ✅ logout
        'sanctum/csrf-cookie', // (gardé mais pas utilisé)
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173', // ✅ ton frontend Vue
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false, // ❌ repassé à false (on n’utilise plus de cookies Sanctum)
];
