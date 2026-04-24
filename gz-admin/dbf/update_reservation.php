<?php
require_once '../admin-contrl/db.php';

$id = $_POST['id'] ?? 0;
$status = $_POST['status'] ?? '';

if (!$id || !$status) {
    echo "error";
    exit;
}

$stmt = $pdo->prepare("UPDATE reservations SET status=? WHERE id=?");
$stmt->execute([$status, $id]);

echo "ok";
