<?php
// auth_check.php
session_start();

// Redirect to login if not authenticated
if (empty($_SESSION['admin_id'])) {
    header('Location: admin-contrl/gz-admin_login.php');
    exit;
}

// Optional: validate session exists in DB (defense in depth)

$stmt = $pdo->prepare("SELECT id FROM admins WHERE id = ? LIMIT 1");
$stmt->execute([$_SESSION['admin_id']]);
if (!$stmt->fetch()) {
    // invalid session
    session_unset();
    session_destroy();
    header('Location: admin-contrl/gz-admin_login.php');
    exit;
}
