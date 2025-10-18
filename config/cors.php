<?php

return [

<<<<<<< HEAD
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
=======
    'paths' => ['api/*', 'sanctum/csrf-cookie'],

    'allowed_methods' => ['*'],

    'allowed_origins' => ['http://localhost:5173', 'http://127.0.0.1:5173'],
>>>>>>> colleague/main

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

<<<<<<< HEAD
    'supports_credentials' => false, // ❌ repassé à false (on n’utilise plus de cookies Sanctum)
=======
    'supports_credentials' => false,

>>>>>>> colleague/main
];
