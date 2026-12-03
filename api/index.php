<?php

$dirs = [
    '/tmp/storage/framework/views',
    '/tmp/storage/bootstrap/cache',
];

foreach ($dirs as $dir) {
    if (! is_dir($dir)) {
        mkdir($dir, 0777, true);
    }
}

if (
    (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https')
    || isset($_SERVER['VERCEL'])
    || isset($_SERVER['VERCEL_URL'])
    || getenv('VERCEL') !== false
    || getenv('VERCEL_URL') !== false
) {
    $_SERVER['HTTPS'] = 'on';
    $_SERVER['SERVER_PORT'] = '443';
}

// Normalisasi SCRIPT_NAME / PHP_SELF agar Symfony/Laravel tidak menganggap "/api"
// sebagai base path (yang membuat semua route /api/* terkena 404 di Vercel).
$_SERVER['SCRIPT_FILENAME'] = __DIR__ . '/../public/index.php';
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF'] = '/index.php';

require __DIR__ . '/../public/index.php';
