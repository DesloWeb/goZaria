<?php
include_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reservation_id = $_POST['reservation_id'] ?? null;
    $status = $_POST['status'] ?? 'pending';

    if ($reservation_id && in_array($status, ['pending', 'paid'])) {
        $stmt = $pdo->prepare("UPDATE reservations SET payment_status = ? WHERE id = ?");
        $stmt->execute([$status, $reservation_id]);
        echo "OK";
    } else {
        echo "Invalid data";
    }
}
?>
