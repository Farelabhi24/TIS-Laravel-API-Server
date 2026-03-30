<?php

use Dedoc\Scramble\Http\Middleware\RestrictedDocsAccess;

return [
    /*
     * Laravel API Server.
     */
    'api_path' => 'api',

    'api_domain' => null,

    'export_path' => 'api.json',

    'info' => [
        'version' => env('APP_VERSION', '1.0.0'),
        'description' => 'Dokumentasi API untuk pengelolaan produk.',
    ],

    'servers' => null,

    'middleware' => [
        // 'web',
        // RestrictedDocsAccess::class,
    ],

    'extensions' => [],
];