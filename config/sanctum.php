<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Stateful Domains
    |--------------------------------------------------------------------------
    |
    | Comme on n’utilise pas Sanctum en mode SPA (cookies), on peut laisser
    | cette config par défaut. Ce paramètre ne sera pas utilisé dans ton cas.
    |
    */
    'stateful' => [],

    /*
    |--------------------------------------------------------------------------
    | Sanctum Guards
    |--------------------------------------------------------------------------
    |
    | Les guards que Sanctum va utiliser pour authentifier.
    | Comme on passe par les tokens personnels (Bearer Token),
    | il n’est pas nécessaire d’avoir autre chose que 'web'.
    |
    */
    'guard' => ['web'],

    /*
    |--------------------------------------------------------------------------
    | Expiration Minutes
    |--------------------------------------------------------------------------
    |
    | Si tu veux que tes tokens expirent automatiquement, définis ici une valeur.
    | null = jamais expiré (il faut les révoquer manuellement avec logout).
    |
    */
    'expiration' => null,

    /*
    |--------------------------------------------------------------------------
    | Token Prefix
    |--------------------------------------------------------------------------
    |
    | Pas obligatoire, mais tu peux ajouter un préfixe aux tokens générés.
    | Exemple: "omra_" pour les identifier facilement.
    |
    */
    'token_prefix' => env('SANCTUM_TOKEN_PREFIX', ''),

    /*
    |--------------------------------------------------------------------------
    | Sanctum Middleware
    |--------------------------------------------------------------------------
    |
    | Comme on n’utilise pas la méthode SPA (cookies HttpOnly),
    | on garde la config par défaut ici.
    |
    */
    'middleware' => [
        'authenticate_session' => Laravel\Sanctum\Http\Middleware\AuthenticateSession::class,
        'encrypt_cookies' => Illuminate\Cookie\Middleware\EncryptCookies::class,
        'validate_csrf_token' => Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class,
    ],

];
