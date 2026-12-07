<?php

/*
|--------------------------------------------------------------------------
| Vercel Serverless Entrypoint for Nudji Daily (Laravel 11)
|--------------------------------------------------------------------------
| Forwards HTTP requests from Vercel Functions to Laravel's public/index.php
| while ensuring writable /tmp directories on Vercel's read-only filesystem.
*/

$tmpRoot = is_dir('/tmp') ? '/tmp' : sys_get_temp_dir();

foreach ([
    "{$tmpRoot}/views",
    "{$tmpRoot}/storage/framework/views",
    "{$tmpRoot}/storage/framework/cache/data",
    "{$tmpRoot}/storage/framework/sessions",
    "{$tmpRoot}/storage/logs",
] as $dir) {
    if (! is_dir($dir)) {
        @mkdir($dir, 0755, true);
    }
}

$defaults = [
    'APP_ENV' => 'production',
    'APP_DEBUG' => 'false',
    'CACHE_STORE' => 'array',
    'SESSION_DRIVER' => 'array',
    'LOG_CHANNEL' => 'stderr',
    'APP_CONFIG_CACHE' => "{$tmpRoot}/config.php",
    'APP_EVENTS_CACHE' => "{$tmpRoot}/events.php",
    'APP_PACKAGES_CACHE' => "{$tmpRoot}/packages.php",
    'APP_ROUTES_CACHE' => "{$tmpRoot}/routes.php",
    'APP_SERVICES_CACHE' => "{$tmpRoot}/services.php",
    'VIEW_COMPILED_PATH' => "{$tmpRoot}/views",
];

foreach ($defaults as $key => $value) {
    if (getenv($key) === false && ! isset($_ENV[$key]) && ! isset($_SERVER[$key])) {
        putenv("{$key}={$value}");
        $_ENV[$key] = $value;
        $_SERVER[$key] = $value;
    }
}

require __DIR__ . '/../public/index.php';
