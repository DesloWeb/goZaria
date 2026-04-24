<?php
/*   ini_set('display_errors', 1);
  error_reporting(E_ALL); */

  require_once '../incl/contrl/conn.php';
  require_once '../incl/contrl/middleware/csrf.php';
  require_once '../incl/contrl/middleware/rate_limit.php';
  require_once '../incl/contrl/middleware/input_hardcheck.php';

  $csrf_token = generate_csrf_token();

  // Get item details
  $item_id = $_GET['id'] ?? null;
  $item = null;
  $order_success = false;
  $order_id = null;

  if ($item_id) {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
  }

  // ✅ Handle form submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_order'])) {

    $item_id = $_POST['item_id'];
    $phone = sanitize_phone($_POST['phone']);
    $full_name = sanitize_string($_POST['full_name']);
    $drop_location = sanitize_textarea($_POST['drop_location']);
    $quantity = sanitize_int($_POST['quantity']);
    $order_type = 'Order'; // you can adjust this later (e.g., 'Reservation')
    $order_place = $item['place_name'] ?? 'Unknown';

    //---CSRF PROTECTION
    if (!validate_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }

    //---Honeypot check
    if (!empty($_POST['website'])) {
        http_response_code(403);
        exit('Bot detected');
    }

    //--- RATE LIMITING GUARD
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!check_rate_limit($pdo, $phone, $ip)) {
        http_response_code(429);
        exit('Too many requests. Please try again later.');
    }

    // Get item price
    $stmt = $pdo->prepare("SELECT price FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $price = (float)$stmt->fetchColumn();

    $total_price = $price * $quantity;

    // Insert order
    $stmt = $pdo->prepare("
      INSERT INTO orders (item_id, order_type, order_place, full_name, phone, drop_location, quantity, total_price)
      VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    $stmt->execute([$item_id, $order_type, $order_place, $full_name, $phone, $drop_location, $quantity, $total_price]);

    // $order_id = $pdo->lastInsertId();

    // $stmt->execute($orderData);

    $order_id = $pdo->lastInsertId();

    // analyze_entity_with_ai('order', $order_id);


    // Redirect to payment page
    header("Location: ../incl/contrl/order-payment.php?order_id=" . urlencode($order_id) . '&&trnxm=orders');
    exit;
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
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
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
      padding: 15px 25px;
      display: flex;
      align-items: center;
      border-bottom: 5px solid var(--accent);
    }
    body.dark header{ background: var(--bg-dark); }
    header h1 {
      margin: 0;
      font-size: 1.4rem;
      text-align: center;
      margin-left: 5%;
      color: var(--accent);
    }
    .toggle-mode {
      background: transparent;
      border: 1px solid var(--accent);
      color: var(--accent);
      border-radius: 15px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
    }
    .toggle-mode:hover { 
      background: var(--accent); 
      color: var(--text-dark);
    }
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
    body.dark .item-preview, 
    body.dark .order-form { background: #1e1e1e; }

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
    .modal.show { visibility: visible; opacity: 1; }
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
    body.dark .modal-content { background: #1e1e1e; color: var(--text-dark); }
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
    footer {
      text-align: center;
      font-size: 0.9rem;
      padding: 1.5rem;
      color: var(--text-light);
    }
    
    footer a {
      color: #16a34a;
      text-decoration: none;
      margin: 0 10px;
    }

    body.dark footer p{
        color: #f8f8f8;
    }
    
    footer a:hover {
      text-decoration: underline;
    }

    body.dark footer {
      color: var(--text-dark);
      border-top: 1px solid rgba(255,255,255,0.1);
    }
    
    .confirm-btn { background: var(--accent); color: white; }
    .cancel-btn { background: #888; color: white; }
    @media (max-width: 768px) {
      main { flex-direction: column; padding: 1rem; }
    }
    .hidden {
      opacity: 0;
      max-height: 0;
      overflow: hidden;
      transition: all 0.6s ease;
    }

    .visible {
      opacity: 1;
      max-height: 500px;
      transition: all 0.6s ease;
    }

    .visible input, .visible textarea{
      opacity: 1;
      max-height: 500px;
      transition: all 0.6s ease;
      padding: 10px;
      border: 1px solid var(--border);
      border-radius: 6px;
      background: transparent;
      color: inherit;
      font-size: 1rem;
      width: 97%;
      margin: 10px 0;
    }

    .hidefast{
      visibility: hidden;
    }
</style>
<body>

<header>
  <button class="toggle-mode" onclick="history.back()">Back</button>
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
    <form id="orderForm" method="POST">
      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
      <input type="hidden" name="item_id" value="<?php echo $item['id'] ?? ''; ?>">
      <input type="hidden" id="itemPrice" value="<?php echo $item['price'] ?? 0; ?>">
      <input type="text" name="website" value="" style="display:none">
      <input type="hidden" name="submit_order" value="1">

        <label>Phone Number:</label>
        <input type="tel" name="phone" id="phone" required>

      <div id="extraFields" class="hidden">
        
        <label>Full Name:</label>
        <input type="text" name="full_name" id="full_name" required>

        <label>Number of Plates:</label>
        <input type="number" name="quantity" id="quantity" min="1" required>

        <label>Drop Location:</label>
        <textarea name="drop_location" id="drop_location" rows="3" required></textarea>
      </div>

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

 <footer>
    <p>&copy; <?php echo date('Y'); ?> myZaria. All rights reserved.</p>
    <div>
      <a href="../../">Home</a> |
      <a href="gozaria/gz-privacy_policy.php">Privacy Policy</a> |
      <a href="gozaria/gz-terms_and_conditions.php">Terms</a> |
      <a href="gozaria/gz-contact_us.php">Contact us</a>
    </div>
  </footer>

 <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
  // Theme handling (keep existing)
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

  //code for auto-fill data on order
  $(document).ready(function () {
  const phoneInput = $('#phone');
  const extraFields = $('#extraFields');
  extraFields.addClass('hidden');

  // Trigger AJAX when user finishes typing or leaves the field
  let typingTimer;
  const doneTypingInterval = 600;

  phoneInput.on('input', function () {
    clearTimeout(typingTimer);
    typingTimer = setTimeout(checkUser, doneTypingInterval);
  });

  function checkUser() {
    const phone = phoneInput.val().trim();
    if (phone.length === 0) {
      extraFields.removeClass('visible').addClass('hidden');
      return;
    }

    $.ajax({
      url: '../incl/contrl/check_user.php',
      type: 'POST',
      data: { 
        phone: phone,
        csrf_token: '<?php echo $csrf_token; ?>'
      },
      dataType: 'json',
      success: function (response) {
        if (response.status === 'found') {
          // Prefill user data if found
          $('#extraFields').removeClass('hidden').addClass('visible');
          $('input[name="full_name"]').val(response.data.full_name);
          // $('input[placeholder="Location"]').val(response.data.location);
          $('textarea').val(response.data.location || '');
          console.log('Existing user found.');
        } else {
          // Show empty form for new user
          $('#extraFields').removeClass('hidden').addClass('visible');
          $('input[placeholder="Full Name"]').val('');
          // $('input[placeholder="Location"]').val('');
          $('textarea').val('');
          console.log('New user — please fill in details.');
        }
      },
      error: function () {
        alert('Error checking user. Please try again.');
      }
    });
  }
});
</script>

</body>
</html>
