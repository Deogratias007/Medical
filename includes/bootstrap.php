<?php

require_once __DIR__ . '/env.php';
load_env_file(__DIR__ . '/../.env');

if (session_status() !== PHP_SESSION_ACTIVE) {
    if (PHP_SAPI === 'cli') {
        if (!isset($_SESSION) || !is_array($_SESSION)) {
            $_SESSION = [];
        }
    } else {
        if (!headers_sent()) {
            session_set_cookie_params([
                'httponly' => true,
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
                'samesite' => 'Lax',
            ]);
        }
        session_start();
    }
}

$config = require __DIR__ . '/../config.php';

$timezone = (string)($config['app_timezone'] ?? 'Europe/Paris');
date_default_timezone_set($timezone);

$logsDir = __DIR__ . '/../logs';
if (!is_dir($logsDir)) {
    @mkdir($logsDir, 0775, true);
}
$logFile = $logsDir . '/app.log';

$isProduction = ($config['app_env'] ?? 'production') === 'production';
ini_set('display_errors', $isProduction ? '0' : '1');
ini_set('log_errors', '1');
ini_set('error_log', $logFile);
error_reporting(E_ALL);

require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/helpers.php';
require_once __DIR__ . '/layout.php';
require_once __DIR__ . '/../db_connect.php';
