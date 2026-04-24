<?php
require_once '../incl/contrl/conn.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $item_id = $_POST['item_id'] ?? '';
  $full_name = $_POST['full_name'] ?? '';
  $phone = $_POST['phone'] ?? '';
  $drop_location = $_POST['drop_location'] ?? '';
  $quantity = intval($_POST['quantity'] ?? 1);

  // Get item price
  $stmt = $pdo->prepare("SELECT price FROM items WHERE id = ?");
  $stmt->execute([$item_id]);
  $item = $stmt->fetch(PDO::FETCH_ASSOC);
  $price = $item['price'] ?? 0;
  $total_price = $price * $quantity;

  // Insert into orders table
  $insert = $pdo->prepare("INSERT INTO orders (item_id, full_name, phone, drop_location, quantity, total_price) VALUES (?, ?, ?, ?, ?, ?)");
  $insert->execute([$item_id, $full_name, $phone, $drop_location, $quantity, $total_price]);

  echo "<script>alert('✅ Order placed successfully!'); window.location.href='index.php';</script>";
}
?>
