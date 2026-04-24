<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

function csrf_token(): string
{
    $token = bin2hex(random_bytes(32));
    $_SESSION['csrf_token'] = $token;
    $_SESSION['csrf_time']  = time();
    return $token;
}

function csrf_validate(?string $token): bool
{
    if (
        empty($token) ||
        empty($_SESSION['csrf_token']) ||
        !hash_equals($_SESSION['csrf_token'], $token)
    ) {
        return false;
    }

    // 10-minute expiry
    if (time() - ($_SESSION['csrf_time'] ?? 0) > 600) {
        return false;
    }

    // Rotate token
    unset($_SESSION['csrf_token'], $_SESSION['csrf_time']);
    return true;
}

function csrf_fail()
{
    http_response_code(403);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid CSRF token'
    ]);
    exit;
}
