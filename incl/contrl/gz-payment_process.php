<?php
require_once 'conn.php';

if (!isset($_GET['reservation_id'])) {
  die("Reservation not found!");
}

$reservation_id = intval($_GET['reservation_id']);

try {
  // ✅ Fetch reservation details joined with the item
  $stmt = $pdo->prepare("
    SELECT 
      r.*, 
      i.name AS item_name, 
      i.price, 
      i.description, 
      i.place_name, 
      i.image_url
    FROM reservations r
    JOIN items i ON r.item_id = i.id
    WHERE r.id = ?
  ");
  $stmt->execute([$reservation_id]);
  $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!$reservation) {
    die("Reservation not found!");
  }

} catch (PDOException $e) {
  die("Error fetching reservation: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>goZaria | Review & Payment</title>
  <script src="https://js.paystack.co/v1/inline.js"></script>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
  body {
    font-family: Arial, sans-serif;
    background-color: #f7f7f7;
    margin: 0;
    padding: 0;
  }
  .container {
    max-width: 600px;
    background: #fff;
    margin: 40px auto;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    overflow: hidden;
  }
  header {
    background: #4682b4;
    color: white;
    padding: 15px;
    text-align: center;
    box-sizing: border-box;
  }
  .item-image {
    width: 100%;
    height: 250px;
    object-fit: cover;
  }
  .details {
    padding: 20px;
  }
  .details h2 {
    margin: 0;
    color: #333;
  }
  .details p {
    color: #555;
  }
  .info-box {
    background: #f9f9f9;
    padding: 10px 15px;
    border-radius: 5px;
    margin-top: 10px;
  }
  .btn {
    display: block;
    width: 100%;
    background: #28a745;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    font-size: 16px;
    margin-top: 15px;
    cursor: pointer;
  }
  .btn:hover {
    background: #218838;
  }
  .alt-btn {
    background: #007bff;
  }
  .alt-btn:hover {
    background: #0056b3;
  }
  .transfer-box {
    margin-top: 20px;
    background: #f1f1f1;
    padding: 10px 15px;
    border-radius: 8px;
  }
  .popup {
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.6);
    display: none;
    align-items: center;
    justify-content: center;
  }
  .popup-content {
    background: white;
    padding: 25px;
    border-radius: 10px;
    text-align: center;
  }

  /* RWD */
  @media (max-width: 500px) {
      header h1{
        font-size: 25px;
      }
      
    }
</style>
<body>

<header>
  <h1>Review Your Reservation</h1>
</header>

<div class="container">
  <img src="../../assets/<?= htmlspecialchars($reservation['image_url']) ?>" class="item-image" alt="<?= htmlspecialchars($reservation['item_name']) ?>">

  <div class="details">
    <h2><?= htmlspecialchars($reservation['item_name']) ?></h2>
    <p><?= htmlspecialchars($reservation['description']) ?></p>
    <p><strong>Price:</strong> ₦<?= htmlspecialchars($reservation['price']) ?> per plate</p>
    <p style="display: none"><strong>From:</strong> <?= htmlspecialchars($reservation['place_name']) ?></p>

    <div class="info-box">
      <p><strong>Full Name:</strong> <?= htmlspecialchars($reservation['full_name']) ?></p>
      <p><strong>Phone:</strong> <?= htmlspecialchars($reservation['phone']) ?></p>
      <p><strong>Location:</strong> <?= htmlspecialchars($reservation['location']) ?></p>
      <p><strong>Plates:</strong> <?= htmlspecialchars($reservation['plates']) ?></p>
      <p><strong>Total:</strong> ₦<?= number_format($reservation['total_price'], 2) ?></p>
      <p><strong>Status:</strong> <?= htmlspecialchars($reservation['status']) ?></p>
    </div>

    <button class="btn" onclick="payWithPaystack()">Pay with Paystack</button>

    <div class="transfer-box">
      <h4>💳 Pay via Bank Transfer</h4>
      <p><strong>Bank:</strong> Opay / Moniepoint</p>
      <p><strong>Account Name:</strong> goZaria Fresh Market</p>
      <p><strong>Account Number:</strong> 1234567890</p>
      <p><strong><a href="#">Click here to pay directly with Opay</a></strong></p>
      <button class="btn alt-btn" onclick="confirmManualPayment()">I’ve Sent Payment</button>
    </div>
  </div>
</div>

<div class="popup" id="successPopup">
  <div class="popup-content">
    <h3>✅ Payment Processing!</h3>
    <p>You will receive a confirmation shortly.</p>
    <button class="btn" onclick="closePopup()">OK</button>
  </div>
</div>

<script>

  // Theme handling (keep existing)
    window.addEventListener('load', () => {
      if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    });
    
  function payWithPaystack() {
      let handler = PaystackPop.setup({
          key: 'pk_test_your_public_key_here', // ⚠️ Replace with real key
          email: "<?= htmlspecialchars($reservation['phone']) ?>@gozaria.com",
          amount: <?= $reservation['total_price'] * 100 ?>, // in kobo
          currency: "NGN",
          ref: "RESV" + Math.floor((Math.random() * 1000000000) + 1),
          callback: function(response) {
              updatePaymentStatus();
              showSuccessPopup();
          },
          onClose: function() {
              alert('Payment window closed.');
          }
      });
      handler.openIframe();
  }

  function confirmManualPayment() {
      updatePaymentStatus();
      showSuccessPopup();
  }

  function updatePaymentStatus() {
      fetch('update_payment_status.php', {
          method: 'POST',
          headers: {'Content-Type': 'application/x-www-form-urlencoded'},
          body: 'reservation_id=<?= $reservation_id ?>&status=paid'
      });
  }

  function showSuccessPopup() {
      document.getElementById('successPopup').style.display = 'flex';
  }

  function closePopup() {
      document.getElementById('successPopup').style.display = 'none';
      window.location.href = '../../'; // redirect home or another page
  }
</script>

</body>
</html>
