<?php
require_once '../admin-contrl/db.php';

$stmt = $pdo->prepare("
    SELECT o.*, i.name AS item_name 
    FROM orders o 
    JOIN items i ON o.item_id = i.id
    ORDER BY o.id DESC
    LIMIT 10
");
$stmt->execute();

$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($orders);
?>
