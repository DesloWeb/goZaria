<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function generate_csrf_token(): string
{
    if (!isset($_SESSION['csrf_token'])) {
        if (function_exists('random_bytes')) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
    }
    return $_SESSION['csrf_token'];
}

function validate_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token) || !hash_equals($_SESSION['csrf_token'], $token)) {
        return false;
    }

    // Rotate token after validation (so next form has a new one)
    unset($_SESSION['csrf_token']);
    return true;
}
