<?php

return [
    /*
    |--------------------------------------------------------------------------
    | JWT Secret
    |--------------------------------------------------------------------------
    |
    | Set via JWT_SECRET in .env (run: php artisan jwt:secret)
    |
    */

    'secret' => env('JWT_SECRET', 'please-set-this'),

    'ttl' => env('JWT_TTL', 60),

    'algo' => env('JWT_ALGO', 'HS256'),

    // other options may be published by the package; keep this minimal for the scaffold
];
