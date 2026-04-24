<?php
/* ini_set('display_errors', 1);
  error_reporting(E_ALL) */;

  session_start();

  require_once '../../incl/contrl/conn.php';
  require_once '../../incl/contrl/middleware/csrf.php';
  require_once '../../incl/contrl/middleware/rate_limit.php';

  $csrf_token = generate_csrf_token();

$success = $error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
  $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_SPECIAL_CHARS));
  $phone = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_SPECIAL_CHARS));
  $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
  $category = trim(filter_input(INPUT_POST, 'category', FILTER_SANITIZE_SPECIAL_CHARS));
  $details = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_SPECIAL_CHARS));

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

  if ($name && $phone && $email && $category && $details) {
    try {
      $stmt = $pdo->prepare("
        INSERT INTO reports (full_name, phone, email, issue_type, message, created_at)
        VALUES (:name, :phone, :email, :category, :details, NOW())
      ");
      $stmt->execute([
        ':name' => $name,
        ':phone' => $phone,
        ':email' => $email,
        ':category' => $category,
        ':details' => $details
      ]);
      $success = "Your report has been successfully submitted.";
    } catch (PDOException $e) {
      $error = "Could not submit your report. Please try again.";
    }
  } else {
    $error = "Please fill in all required fields.";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>goZaria | Report issue</title>
  <meta http-equiv="expires" content="Sun, 01 Jan 2014 00:00:00 GMT"/>
  <meta http-equiv="pragma" content="no-cache" />
  <link rel="shortcut icon" href="../../favicon.ico" type="image/x-icon"/>
</head>
<style>
    :root {
      --primary: #e74c3c;
      --bg-light: #ffffff;
      --text-dark: #222;
      --text-light: #666;
      --card-bg: #f8f8f8;
      --bg-dark: #121212;
      --text-dark-mode: #f0f0f0;
      --card-dark: #1e1e1e;
      --max-width: 800px;
    }

    body {
      font-family: "Poppins", sans-serif;
      background: var(--bg-light);
      color: var(--text-dark);
      margin: 0;
      transition: background 0.3s, color 0.3s;
    }

    body.dark {
      background: var(--bg-dark);
      color: var(--text-dark-mode);
    }

    header {
      text-align: center;
      padding: 2rem 1rem;
      border-bottom: 2px solid var(--primary);
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 1rem;
    }

    .logo {
      height: 60px;
      width: auto;
      transition: opacity var(--transition);
      border-radius: 20px;
    }

    .toggle-mode {
      background: transparent;
      border: 1px solid var(--primary);
      color: var(--primary);
      border-radius: 15px;
      padding: 6px 12px;
      cursor: pointer;
      transition: 0.3s;
      margin: 10px;
    }

    main {
      max-width: var(--max-width);
      margin: 2rem auto;
      background: var(--card-bg);
      padding: 2rem;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      transition: background 0.3s;
    }

    body.dark main {
      background: var(--card-dark);
    }

    h1 {
      font-size: 1.8rem;
      margin-bottom: 0.5rem;
    }

    p {
      color: var(--text-light);
      font-size: 1.1rem;
      text-align: center;
    }

    body.dark p{
        color: #f8f8f8;
    }

    label {
      display: block;
      margin-top: 1rem;
      font-weight: 500;
    }

    input, textarea, select {
      width: 100%;
      padding: 10px;
      margin-top: 0.5rem;
      border: 1px solid #ccc;
      border-radius: 6px;
      font-size: 1rem;
      background: inherit;
      color: inherit;
    }

    input:focus, textarea:focus, select:focus{
        outline: 0;
        border-color: #e74c3c;
    }

    body.dark select {
        background-color: #222;
    }

    button {
      margin-top: 1.5rem;
      background: var(--primary);
      color: #fff;
      border: none;
      padding: 12px 20px;
      border-radius: 6px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.3s;
    }

    button:hover {
      background: #c0392b;
      color: snow;
    }

    .msg {
      margin-top: 10px;
      padding: 10px;
      border-radius: 5px;
      text-align: center;
    }
    .msg.success { background: #d4edda; color: #155724; }
    .msg.error { background: #f8d7da; color: #721c24; }

    @media (max-width: 600px) {
      main {
        margin: 1rem;
        padding: 1.5rem;
      }
    }
</style>
<body>
  <header>
    <!-- ✅ Theme-sensitive logo -->
    <img src="../../assets/logo/gozaria-small-white-logo1-1.png" alt="goZaria Logo" class="logo" id="siteLogo">
    <h1>Report an Issue</h1>
  </header>
    <button class="toggle-mode" onclick="history.back()">Back</button>
  <main>
    <p>Found a problem with your order, reservation, or experience? Please describe the issue below, and our team will look into it promptly.</p>

    <?php if ($success): ?>
      <div class="msg success"><?= htmlspecialchars($success) ?></div>
    <?php elseif ($error): ?>
      <div class="msg error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" action="">
      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" required>

      <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($csrf_token); ?>">
      <label for="email">Phone Number</label>
      <input type="text" id="phone" name="phone" required>
      <input type="text" name="website" value="" style="display:none">

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required>

      <label for="category">Issue Type</label>
      <select id="category" name="category" required>
        <option value="">Select one</option>
        <option value="order">Order Issue</option>
        <option value="reservation">Reservation Issue</option>
        <option value="payment">Payment Problem</option>
        <option value="website">Website Bug</option>
        <option value="other">Other</option>
      </select>

      <label for="message">Describe the Issue</label>
      <textarea id="message" name="message" rows="5" required></textarea>

      <button type="submit">Submit Report</button>
    </form>
  </main>

 <?php include_once 'gz-footer.php'; ?>