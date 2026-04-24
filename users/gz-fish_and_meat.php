<?php
  require_once '../incl/contrl/conn.php';
  $pageTitle = 'myZaria | Fish and Meat';
  $page = 'fish & Meat';

  try {
    $stmt = $pdo->query("SELECT * FROM items");
    $items = $stmt->fetchAll(PDO::FETCH_ASSOC);
  } catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
  }

  include_once 'sidebar.php';
?>

    <div class="items-grid">
      <?php foreach ($items as $item): ?>
        <div class="item-card">
          <img src="../assets/<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
          <h3><?= htmlspecialchars($item['name']) ?></h3>
          <p><?= htmlspecialchars($item['description']) ?></p>
          <div class="price">₦<?= htmlspecialchars($item['price']) ?></div>
          <button style="background-color: #2ecc71"; onclick="window.location.href='gz-orders.php?id=<?= $item['id'] ?>'">Order</button>
          <button onclick="window.location.href='gz-reserves.php?id=<?= $item['id'] ?>'">Reserve</button>
        </div>
      <?php endforeach; ?>
    </div>
  </div>

<?php include_once '../incl/footer.php'; ?>