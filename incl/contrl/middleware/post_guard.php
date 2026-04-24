<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/csrf.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1️⃣ Verify incoming token
    verify_csrf_token($_POST['csrf_token'] ?? null);

    // 2️⃣ Rotate token (invalidate old one)
    unset($_SESSION['csrf_token']);

    // 3️⃣ Generate a fresh token for next request
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    define('NEW_CSRF_TOKEN', $_SESSION['csrf_token']);
}
