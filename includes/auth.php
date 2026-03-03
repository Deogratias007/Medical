<?php

function is_logged_in(): bool
{
    return !empty($_SESSION['auth_user']);
}

function require_auth(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }

    $timeout = (int)($GLOBALS['config']['session']['timeout_seconds'] ?? 1800);
    $lastActivity = (int)($_SESSION['last_activity'] ?? 0);
    if ($lastActivity > 0 && (time() - $lastActivity) > $timeout) {
        $_SESSION = [];
        session_destroy();
        header('Location: login.php');
        exit;
    }

    $_SESSION['last_activity'] = time();
}

function current_username(): string
{
    return $_SESSION['auth_user'] ?? '';
}
