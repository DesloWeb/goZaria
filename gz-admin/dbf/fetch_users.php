<?php
require_once '../admin-contrl/db.php';

$stmt = $pdo->prepare("SELECT * FROM users ORDER BY id DESC LIMIT 50");
$stmt->execute();

echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
?>
