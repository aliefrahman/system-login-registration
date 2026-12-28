<?php

declare(strict_types=1);

use App\Core\Env;

return [
    'app' => [
        'name' => (string) Env::get('APP_NAME', 'Secure Login & Registration System'),
        'env' => (string) Env::get('APP_ENV', 'production'),
        'debug' => filter_var(Env::get('APP_DEBUG', false), FILTER_VALIDATE_BOOLEAN),
        'url' => rtrim((string) Env::get('APP_URL', 'http://localhost:8000'), '/'),
    ],
    'session' => [
        'lifetime' => (int) Env::get('SESSION_LIFETIME', 0),
        'path' => '/',
        'domain' => (string) Env::get('SESSION_DOMAIN', ''),
        'secure' => filter_var(Env::get('SESSION_SECURE', false), FILTER_VALIDATE_BOOLEAN),
        'httponly' => true,
        'samesite' => 'Strict',
    ],
    'db' => [
        'connection' => (string) Env::get('DB_CONNECTION', 'pgsql'),
        'host' => (string) Env::get('DB_HOST', '127.0.0.1'),
        'port' => (int) Env::get('DB_PORT', 5432),
        'name' => (string) Env::get('DB_NAME', 'multi_role_auth'),
        'user' => (string) Env::get('DB_USER', 'postgres'),
        'pass' => (string) Env::get('DB_PASS', ''),
    ],
];
