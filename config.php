<?php

return [
    'app_env' => getenv('APP_ENV') ?: 'production',
    'app_timezone' => getenv('APP_TIMEZONE') ?: 'Europe/Paris',
    'session' => [
        'timeout_seconds' => (int)(getenv('APP_SESSION_TIMEOUT') ?: 1800),
    ],
    'db' => [
        'host' => getenv('DB_HOST') ?: 'localhost',
        'name' => getenv('DB_NAME') ?: 'medical',
        'user' => getenv('DB_USER') ?: 'root',
        'pass' => getenv('DB_PASS') ?: '',
        'charset' => 'utf8mb4',
    ],
    'auth' => [
        'username' => getenv('APP_ADMIN_USER') ?: 'admin',
        'password' => getenv('APP_ADMIN_PASS') ?: 'ChangeMe123!',
        'password_hash' => getenv('APP_ADMIN_PASS_HASH') ?: '',
    ],
];
