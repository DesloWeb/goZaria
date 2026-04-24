<?php
require_once '../admin-contrl/db.php';
header('Content-Type: application/json');

try {
    $sql = "SELECT id, name, price, place_name, location, category, image_url, created_at
            FROM items
            ORDER BY id DESC
            LIMIT 10";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($items);

} catch (Exception $e) {
    echo json_encode([]);
}
?>
