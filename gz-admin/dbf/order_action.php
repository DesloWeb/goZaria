<?php
require_once '../admin-contrl/db.php';

$id = intval($_POST['id'] ?? 0);
$action = $_POST['action'] ?? '';

if (!$id || !$action) {
    echo json_encode(['status'=>'error','msg'=>'Invalid request']);
    exit;
}

$newStatus = $action === "accept" ? "accepted" : "rejected";

$stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
$ok = $stmt->execute([$newStatus, $id]);

echo json_encode([
    'status' => $ok ? 'success' : 'error',
    'msg' => $ok ? "Order updated" : "Update failed"
]);
?>
