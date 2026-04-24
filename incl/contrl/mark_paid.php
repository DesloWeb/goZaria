<?php
require_once 'conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['order_id'])) {
  $order_id = intval($_POST['order_id']);

  try {
    $stmt = $pdo->prepare("UPDATE orders SET status = 'paid', updated_at = NOW() WHERE id = ?");
    $stmt->execute([$order_id]);

    if ($stmt->rowCount() > 0) {
      echo "success";
    } else {
      echo "nochange";
    }
  } catch (PDOException $e) {
    echo "error: " . $e->getMessage();
  }
} else {
  echo "invalid";
}
?>
