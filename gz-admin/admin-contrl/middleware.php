<?php
/**
 * goZaria Global Admin Middleware
 * - Auth
 * - CSRF
 * - Honeypot
 * - AJAX safe
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/auth_check.php';
require_once __DIR__ . '/csrf.php';
require_once __DIR__ . '/honeypot.php';

/**
 * Detect write actions automatically
 */
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

// Only protect state-changing requests
if (in_array($method, ['POST', 'PUT', 'PATCH', 'DELETE'])) {

    // Honeypot (silent bot kill)
    honeypot_check('website');

    // CSRF validation
    $token = $_POST['csrf_token']
        ?? $_SERVER['HTTP_X_CSRF_TOKEN']
        ?? null;

    if (!csrf_validate($token)) {
        csrf_fail();
    }
}
