<?php
require_once '../admin-contrl/db.php';

$user_id = intval($_GET['id'] ?? 0);
$phone = $_GET['phone'] ?? "";

if (!$phone) {
    echo json_encode([]);
    exit;
}

$stmt = $pdo->prepare("
    (SELECT 'order' AS type, id, item_id, created_at 
     FROM orders 
     WHERE phone = ?
     ORDER BY id DESC
     LIMIT 5)
    
    UNION ALL
    
    (SELECT 'reservation' AS type, id, item_id, created_at 
     FROM reservations 
     WHERE phone = ?
     ORDER BY id DESC
     LIMIT 5)

    ORDER BY created_at DESC
    LIMIT 5
");
$stmt->execute([$phone, $phone]);

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
