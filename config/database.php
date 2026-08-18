<?php
$envFile = __DIR__ . '/../app/.env';
$env = [];
if (file_exists($envFile)) {
    $parsed = parse_ini_file($envFile);
    if (is_array($parsed)) {
        $env = $parsed;
    }
}

return [
    'host' => $env['DB_HOST'] ?? 'localhost',
    'name' => $env['DB_NAME'] ?? 'db_peminjaman_sekolah',
    'user' => $env['DB_USER'] ?? 'root',
    'pass' => $env['DB_PASS'] ?? '',
];
