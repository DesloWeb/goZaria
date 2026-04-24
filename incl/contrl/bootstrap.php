<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/csrf.php';

// Ensure token exists for this request
$__CSRF_TOKEN__ = generate_csrf_token();

/**
 * Output CSRF hidden input automatically
 */
function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8') .
        '">';
}
