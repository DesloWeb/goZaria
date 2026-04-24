<?php
require_once '../incl/contrl/conn.php';

// Get item details from URL
$item_id = $_GET['id'] ?? null;
$item = null;

if ($item_id) {
  $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
  $stmt->execute([$item_id]);
  $item = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>goZaria | Place order</title>
  <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT"/>
  <meta http-equiv="pragma" content="no-cache" />
  <link rel="shortcut icon" href="../favicon.ico" type="image/x-icon"/>
  <?php include_once '../contrl/no_cache.php'; ?>
  <style>
    :root {
      --bg-light: #ffffff;
      --text-light: #222;
      --bg-dark: #121212;
      --text-dark: #f0f0f0;
      --accent: #2ecc71;
      --accent-hover: #27ae60;
      --border: #ccc;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      background: var(--bg-light);
      color: var(--text-light);
      margin: 0;
      transition: background 0.3s, color 0.3s;
    }

    body.dark {
      background: var(--bg-dark);
      color: var(--text-dark);
    }

    header {
      background: var(--bg-light);
      color: white;
      padding: 15px 25px;
      display: flex;
      /* justify-content: space-between; */
      align-items: center;
      border-bottom: 5px solid var(--accent);
    }

    body.dark header{
      background: var(--bg-dark);
    }

    header h1 {
      margin: 0;
      font-size: 1.4rem;
      text-align: center;
      margin-left: 5%;
      color: var(--accent);
    }

    .toggle-mode {
      background: transparent;
      border: 1px solid white;
      color: white;
      border-radius: 15px;
      padding: 6px 12px;
      cursor: pointer;
      border-color: var(--accent);
      color: var(--accent);
      transition: 0.3s;
    }
    .toggle-mode:hover { background: rgba(255,255,255,0.2); }

    main {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      padding: 2rem;
      justify-content: center;
    }

    .item-preview, .order-form {
      flex: 1 1 320px;
      background: rgba(255,255,255,0.9);
      border-radius: 12px;
      padding: 1.5rem;
      box-shadow: 0 3px 10px rgba(0,0,0,0.1);
      transition: background 0.3s, color 0.3s;
    }

    body.dark .item-preview, body.dark .order-form {
      background: #1e1e1e;
    }

    .item-preview img {
      width: 100%;
      border-radius: 10px;
      margin-bottom: 1rem;
    }

    .order-form form {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .order-form input, .order-form textarea {
      padding: 10px;
      border: 1px solid var(--border);
      border-radius: 6px;
      background: transparent;
      color: inherit;
      font-size: 1rem;
    }

    .order-form button {
      background: var(--accent);
      color: white;
      border: none;
      padding: 12px;
      border-radius: 6px;
      font-size: 1.1rem;
      cursor: pointer;
      transition: background 0.3s;
    }
    .order-form button:hover { background: var(--accent-hover); }

    /* Modal */
    .modal {
      position: fixed;
      inset: 0;
      background: rgba(0,0,0,0.6);
      display: flex;
      justify-content: center;
      align-items: center;
      visibility: hidden;
      opacity: 0;
      transition: visibility 0s, opacity 0.3s ease;
      z-index: 1000;
    }

    .modal.show {
      visibility: visible;
      opacity: 1;
    }

    .modal-content {
      background: var(--bg-light);
      color: var(--text-light);
      padding: 2rem;
      border-radius: 12px;
      width: 90%;
      max-width: 400px;
      text-align: center;
      box-shadow: 0 4px 20px rgba(0,0,0,0.3);
      transition: background 0.3s, color 0.3s;
    }

    body.dark .modal-content {
      background: #1e1e1e;
      color: var(--text-dark);
    }

    .modal-buttons {
      margin-top: 1.5rem;
      display: flex;
      justify-content: space-around;
    }

    .modal-buttons button {
      padding: 10px 18px;
      border: none;
      border-radius: 6px;
      font-size: 1rem;
      cursor: pointer;
    }

    .confirm-btn { background: var(--accent); color: white; }
    .cancel-btn { background: #888; color: white; }

    @media (max-width: 768px) {
      main { flex-direction: column; padding: 1rem; }
    }
  </style>
</head>
<body>

<header>
  <button class="toggle-mode" onclick="history.back()">Back</button>
  <!-- <button class="toggle-mode" onclick="toggleMode()">Toggle Mode</button> -->
  <h1>Place Order</h1>
</header>

<main>
  <?php if ($item): ?>
  <div class="item-preview">
    <img src="../assets/<?php echo htmlspecialchars($item['image_url']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
    <h2><?php echo htmlspecialchars($item['name']); ?></h2>
    <p><?php echo htmlspecialchars($item['description']); ?></p>
    <p><strong>₦<?php echo number_format($item['price'], 2); ?></strong></p>
    <p>FROM: <?php echo htmlspecialchars($item['place_name']); ?></p>
  </div>
  <?php else: ?>
  <p>Item not found.</p>
  <?php endif; ?>

  <div class="order-form">
    <h2>Order Details</h2>
    <form id="orderForm" action="process_order.php" method="POST">
      <input type="hidden" name="item_id" value="<?php echo $item['id'] ?? ''; ?>">
      <input type="hidden" id="itemPrice" value="<?php echo $item['price'] ?? 0; ?>">

      <label>Phone Number:</label>
      <input type="tel" name="phone" id="phone" required>
      
      <label>Full Name:</label>
      <input type="text" name="full_name" id="full_name" required>

      <label>Number of Plates:</label>
      <input type="number" name="quantity" id="quantity" min="1" required>

      <label>Drop Location:</label>
      <textarea name="drop_location" id="drop_location" rows="3" required></textarea>

      <button type="button" id="previewBtn">Proceed to Order</button>
    </form>
  </div>
</main>

<!-- Modal -->
<div class="modal" id="summaryModal">
  <div class="modal-content">
    <h3>Confirm Your Order</h3>
    <p><strong>Item:</strong> <span id="summaryItem"></span></p>
    <p><strong>Quantity:</strong> <span id="summaryQty"></span></p>
    <p><strong>Total:</strong> ₦<span id="summaryTotal"></span></p>
    <div class="modal-buttons">
      <button class="cancel-btn" onclick="closeModal()">Cancel</button>
      <button class="confirm-btn" onclick="submitOrder()">Confirm</button>
    </div>
  </div>
</div>

<script>
  window.addEventListener('load', () => {
      if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    });

  const modal = document.getElementById('summaryModal');
  const orderForm = document.getElementById('orderForm');
  const previewBtn = document.getElementById('previewBtn');
  const itemPrice = parseFloat(document.getElementById('itemPrice').value || 0);

  function openModal() { modal.classList.add('show'); }
  function closeModal() { modal.classList.remove('show'); }
  function submitOrder() { orderForm.submit(); }

  previewBtn.addEventListener('click', () => {
    const name = document.getElementById('full_name').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const location = document.getElementById('drop_location').value.trim();
    const quantity = parseInt(document.getElementById('quantity').value);

    if (!name || !phone || !location || !quantity) {
      alert('Please fill in all fields.');
      return;
    }

    const total = (itemPrice * quantity).toFixed(2);
    document.getElementById('summaryItem').textContent = "<?php echo htmlspecialchars($item['name'] ?? 'Unknown Item'); ?>";
    document.getElementById('summaryQty').textContent = quantity;
    document.getElementById('summaryTotal').textContent = total;

    openModal();
  });
</script>

</body>
</html>
