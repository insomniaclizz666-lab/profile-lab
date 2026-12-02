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

require __DIR__ . '/../public/index.php';
