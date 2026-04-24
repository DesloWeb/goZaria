<?php
  // Include DB connection
  include_once 'conn.php';

  // Get order ID safely
  $order_id = $_GET['order_id'] ?? null;

  if (!$order_id) {
    die("<h2 style='text-align:center;margin-top:50px;'>Invalid or missing order ID.</h2>");
  }

  try {
    // Fetch order + item info (total price, item image, item name)
    $stmt = $pdo->prepare("
      SELECT 
        o.id AS order_id,
        o.total_price AS amount,
        o.quantity AS quantity,
        i.name AS item_name,
        i.image_url
      FROM orders o
      JOIN items i ON o.item_id = i.id
      WHERE o.id = ?
    ");
    $stmt->execute([$order_id]);
    $order = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$order) {
      die("<h2 style='text-align:center;margin-top:50px;'>Order not found or invalid ID.</h2>");
    }

    // Extract order data
    $amount = $order['amount'];
    $item_name = $order['item_name'];
    $image_url = $order['image_url'];
    $quantity = $order['quantity'];

  } catch (PDOException $e) {
    die("Database error: " . htmlspecialchars($e->getMessage()));
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>myZaria | Payment Page</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://js.paystack.co/v1/inline.js"></script>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
  body {
    font-family: 'Poppins', sans-serif;
    background: #f4f4f4;
    margin: 0;
    padding: 0;
  }
  .container {
    max-width: 450px;
    margin: 60px auto;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    padding: 30px;
  }
  h2 { text-align: center; color: #333; }
  img.item-img {
    width: 100%;
    max-height: 200px;
    object-fit: cover;
    border-radius: 8px;
    margin-bottom: 15px;
  }
  .payment-option {
    border: 2px solid #ddd;
    border-radius: 8px;
    margin: 15px 0;
    padding: 15px;
    cursor: pointer;
    transition: 0.3s;
  }
  .payment-option:hover { border-color: #28a745; }
  .pay-btn {
    width: 100%;
    padding: 15px;
    background: #28a745;
    color: white;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-size: 16px;
  }
  .pay-btn:hover { background: #218838; }
  #success-popup {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.7);
    justify-content: center; align-items: center;
  }
  #success-popup .box {
    background: #fff;
    padding: 30px;
    border-radius: 10px;
    text-align: center;
    width: 90%;
    max-width: 350px;
  }
  #success-popup h3 { color: #28a745; }
</style>
<body>

<div class="container">
  <h2>Complete Your Payment</h2>

  <img src="../../assets/<?= htmlspecialchars($image_url) ?>" alt="Item Image" class="item-img">

  <p><strong>Item:</strong> <?= htmlspecialchars($item_name) ?></p>
  <p><strong>Quantity:</strong> <?= htmlspecialchars($quantity) ?></p>
  <p><strong>Total Amount:</strong> ₦<?= number_format($amount, 2) ?></p>


  <h3>Select Payment Method</h3>

  <div class="payment-option" onclick="payWithPaystack()">💳 Pay with Card (Paystack)</div>

  <div class="payment-option" onclick="showBankTransferInfo()">🏦 Mobile Transfer to Opay / Moniepoint</div>

  <div id="bank-details" style="display:none; margin-top:15px;">
    <p><strong>Bank Name:</strong> Opay Bank</p>
    <p><strong>Account Name:</strong> goZaria</p>
    <p><strong>Account Number:</strong> 1234567890</p>
    <p><strong><a href="#">Click here to pay directly with Opay</a></strong></p>
    <p style="margin-top:10px;"><strong>Alternative:</strong> Moniepoint Bank - 9876543210</p>
    <button class="pay-btn" onclick="confirmTransfer()">I’ve Sent the Transfer</button>
  </div>
</div>

<div id="success-popup">
  <div class="box">
    <h3>✅ Payment Successful!</h3>
    <p>Thank you! Your payment has been recorded.</p>
    <button class="pay-btn" onclick="closePopup()">Close</button>
  </div>
</div>

<script>

  // Theme handling (keep existing)
    window.addEventListener('load', () => {
      if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    });
    
function payWithPaystack() {
  var handler = PaystackPop.setup({
    key: 'pk_test_1234567890abcdef1234567890abcdef', // replace with your Paystack public key
    email: 'customer@email.com',
    amount: <?= intval($amount * 100) ?>,
    currency: 'NGN',
    ref: 'GOZ' + Math.floor((Math.random() * 1000000000) + 1),
    metadata: { 
      custom_fields: [
        { display_name: "Item Purchased", value: "<?= $item_name ?>" },
        { display_name: "Quantity", value: "<?= $quantity ?>" }
      ] 
    },
    callback: function(response) {
      // Mark order as paid
      updateOrderStatus('<?= $order_id ?>');
    },
    onClose: function() {
      alert('Payment window closed.');
    }
  });
  handler.openIframe();
}

function showBankTransferInfo() {
  document.getElementById('bank-details').style.display = 'block';
}

function confirmTransfer() {
  // Simulate successful transfer
  // updateOrderStatus('<?= $order_id ?>');
  window.location.href = '../../';
}

function updateOrderStatus(orderId) {
  fetch('mark_paid.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
    body: 'order_id=' + orderId
  })
  .then(res => res.text())
  .then(data => {
    if (data.trim() === 'success') {
      showPopup();
    } else {
      alert('Error updating payment status: ' + data);
    }
  })
  .catch(err => alert('Network error: ' + err));
}

function showPopup() {
  document.getElementById('success-popup').style.display = 'flex';
}

function closePopup() {
  document.getElementById('success-popup').style.display = 'none';
  window.location.href = 'order_success.php?order_id=<?= $order_id ?>';
}
</script>
</body>
</html>
