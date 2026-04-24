<?php
/*   ini_set('display_errors', 1);
  error_reporting(E_ALL); */

  // declare(strict_types=1);
  session_start();

  require_once '../incl/contrl/conn.php';
  require_once '../incl/contrl/middleware/csrf.php';
  require_once '../incl/contrl/middleware/rate_limit.php';
  require_once '../incl/contrl/middleware/input_hardcheck.php';
  
  $csrf_token = generate_csrf_token();
  
  // Step 1: Get item details
  $item_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
  if (!$item_id || $item_id < 1) {
      http_response_code(404);
      exit('Item not found');
  }

  try {
    $stmt = $pdo->prepare("SELECT * FROM items WHERE id = ?");
    $stmt->execute([$item_id]);
    $item = $stmt->fetch(PDO::FETCH_ASSOC);
    if (!$item) die("Item not found!");
  } catch (PDOException $e) {
    die("Error: " . $e->getMessage());
  }

  // Step 2: Handle reservation submission
  if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //-- get details
    $fullname = sanitize_string($_POST['fullname']);
    $phone = sanitize_phone($_POST['phone']);
    $location = sanitize_textarea($_POST['location']);
    $plates = sanitize_int($_POST['plates']);
    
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

    if ($fullname && $phone && $location && $plates > 0) {
      // Calculate total amount
      $amount = (float)$item['price'] * $plates;

      try {
        // ✅ Insert into reservations table
        $stmt = $pdo->prepare("
          INSERT INTO reservations (item_id, order_type, order_place, full_name, phone, location, plates, total_price, status, image_url)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', ?)
        ");
        $stmt->execute([
          $item_id,
          $item['name'],
          $item['place_name'],
          $fullname,
          $phone,
          $location,
          $plates,
          $amount,
          $item['image_url']
        ]);

        // Get the new reservation ID
        // $reservation_id = $pdo->lastInsertId();

        // $stmt->execute($reservationData);
        $reservation_id = $pdo->lastInsertId();

        // analyze_entity_with_ai('reservation', $reservation_id);


        // ✅ Redirect straight to payment page
        header("Location: ../incl/contrl/gz-payment_process.php?reservation_id=" . $reservation_id);
        exit;

      } catch (PDOException $e) {
        $error = "Error saving reservation: " . $e->getMessage();
      }
    } else {
      $error = "Please fill all fields correctly.";
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>myZaria | Reservation</title>
  <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT"/>
  <meta http-equiv="pragma" content="no-cache" />
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
 <style>
    :root {
      --bg-color: #ffffff;
      --text-color: #333;
      --card-bg: #f8f8f8;
      --button-bg: #007bff;
      --button-hover: #0056b3;
    }
    body.dark {
      --bg-color: #121212;
      --text-color: #f0f0f0;
      --card-bg: #1e1e1e;
      --button-bg: #1e90ff;
      --button-hover: #4682b4;
    }

    body {
      background-color: var(--bg-color);
      color: var(--text-color);
      padding: 0;
      margin: 0;
      font-family: Arial, sans-serif;
    }

    header {
      color: white;
      width: 100%;
      padding: 15px 25px;
      box-sizing: border-box;
      justify-content: space-between;
      align-items: center;
      border-bottom: 5px solid #4682b4;
    }

    body.dark header {
      background: var(--bg-color);
    }

    header h1 {
      margin: 0;
      font-size: 1.4rem;
      display: inline-block;
      margin-left: 5%;
      text-align: left;
      color: #4682b4;
    }

    .toggle-mode {
      background: transparent;
      border: 1px solid #4682b4;
      color: #4682b4;
      border-radius: 15px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
    }

    .container {
      max-width: 600px;
      margin: 0 auto;
      background: var(--card-bg);
      padding: 45px;
      box-sizing: border-box;
      border-radius: 10px;
      box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }

    img {
      width: 100%;
      height: 250px;
      object-fit: cover;
      border-radius: 10px;
    }

    input, textarea {
      width: 97%;
      padding: 10px;
      margin: 10px 0;
      border: 1px solid #ccc;
      border-radius: 5px;
      font-size: 1rem;
    }

    input:focus, textarea:focus {
      border: 1px solid #4682b4;
      transition: 1s ease-in-out;
    }

    body.dark input, body.dark textarea {
      background-color: var(--card-bg);
      color: snow;
      outline: none;
      border: 1px solid lightgrey;
    }

    body.dark ::placeholder {
      color: lightgrey;
    }

    button {
      background-color: var(--button-bg);
      color: #fff;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      cursor: pointer;
      transition: background 0.3s;
    }

    button:hover {
      background-color: var(--button-hover);
      color: snow;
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
    <h1>Make a reservation</h1>
  </header>
    <br>
  <div class="container">
    <img src="../assets/<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>">
    <h2><?= htmlspecialchars($item['name']) ?></h2>
    <p><?= htmlspecialchars($item['description']) ?></p>
    <p><strong>Price:</strong> ₦<?= htmlspecialchars($item['price']) ?> per plate</p>
    <p>FROM: <?= htmlspecialchars($item['place_name']); ?></p>

    <?php if (!empty($error)): ?>
      <p style="color:red;"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
      <input type="tel" name="phone" id="phone" placeholder="Phone Number" required>

      <div id="extraFields" class="hidden">
        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
        <input type="text" name="website" value="" style="display:none">
        <input type="text" name="fullname" placeholder="Full Name" required>
        <input type="number" name="plates" placeholder="Number of Plates" min="1" required>
        <textarea name="location" id="location" placeholder="Location" required></textarea>
      </div>
      <br><br>
      <button type="submit">Proceed to Payment</button>
    </form>
  </div>
    <br>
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
    // ✅ Keep dark mode state only
    window.addEventListener('load', () => {
      if (localStorage.getItem('theme') === 'dark') document.body.classList.add('dark');
    });

    //for auto form completion
    $(document).ready(function () {
      const phoneInput = $('#phone');
      const extraFields = $('#extraFields');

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
          data: { phone },
          dataType: 'json',
          success: function (response) {
            if (response.status === 'found') {
              // Prefill user data if found
              $('#extraFields').removeClass('hidden').addClass('visible');
              $('input[placeholder="Full Name"]').val(response.data.full_name);
              // $('input[placeholder="location"]').val(response.data.location);
              $('textarea').val(response.data.location || '');
              console.log('Existing user found.');
            } else {
              // Show empty form for new user
              $('#extraFields').removeClass('hidden').addClass('visible');
              $('input[placeholder="Full Name"]').val('');
              $('input[placeholder="Location"]').val('');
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
