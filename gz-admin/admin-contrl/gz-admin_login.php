<?php
  // login.php
  require_once 'db.php';
  session_start();

  // set secure session cookie params (adjust for your environment)
  $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'); // set true when using HTTPS
  session_set_cookie_params([
      'lifetime' => 0,
      'path' => '/',
      'domain' => $_SERVER['HTTP_HOST'],
      'secure' => $secure,
      'httponly' => true,
      'samesite' => 'Lax',
  ]);

  if (empty($_SESSION['csrf_token'])) {
      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
  }

  $errors = [];

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      // CSRF
      if (!hash_equals($_SESSION['csrf_token'] ?? '', $_POST['csrf_token'] ?? '')) {
          $errors[] = "Invalid request.";
      } else {
          // simple throttle: max 6 attempts per session
          if (!isset($_SESSION['login_attempts'])) $_SESSION['login_attempts'] = 0;
          if ($_SESSION['login_attempts'] > 5) {
              $errors[] = "Too many login attempts. Try again later.";
          } else {
              $username = trim($_POST['username'] ?? '');
              $password = $_POST['password'] ?? '';

              if ($username === '' || $password === '') {
                  $errors[] = "Provide username and password.";
              } else if (!empty($_POST['website'])) {
                  $errors[] = "Invalid request.";
              } else {
                  $stmt = $pdo->prepare("SELECT id, username, password, fullname FROM admins WHERE username = ? LIMIT 1");
                  $stmt->execute([$username]);
                  $admin = $stmt->fetch();
                  if ($admin && password_verify($password, $admin['password'])) {
                      // login success
                      session_regenerate_id(true);
                      $_SESSION['admin_logged_in'] = true;
                      $_SESSION['admin_id'] = $admin['id'];
                      $_SESSION['admin_username'] = $admin['username'];
                      $_SESSION['admin_fullname'] = $admin['fullname'];
                      $_SESSION['csrf_token'] = bin2hex(random_bytes(32));

                      // update last_login
                      $u = $pdo->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
                      $u->execute([$admin['id']]);

                      // reset attempts
                      $_SESSION['login_attempts'] = 0;

                      header('Location: ../gz-admin_dashboard.php');
                      exit;
                  } else {
                      $_SESSION['admin_logged_in'] = false;
                      $_SESSION['login_attempts'] += 1;
                      $errors[] = "Invalid credentials.";
                  }
              }
          }
      }
  }
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Admin Login — goZaria</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body{font-family:system-ui,Segoe UI,Roboto,Helvetica,Arial;display:flex;min-height:100vh;align-items:center;justify-content:center;background:#eef2f7;margin:0}
    .card{width:100%;max-width:420px;background:#fff;padding:20px;border-radius:10px;box-shadow:0 8px 28px rgba(11,18,30,0.06); box-sizing: border-box;}
    input{width:100%;padding:10px; box-sizing: border-box;border-radius:8px;border:1px solid #ddd;margin-bottom:12px;font-size:15px}
    button{background:#0b74de;color:#fff;padding:10px 12px;border:0;border-radius:8px;font-weight:700}
    .err{color:#b00020;margin-bottom:10px}
</style>
<body>
  <div class="card">
    <h2>Admin Login</h2>
    <?php if ($errors): ?>
      <div class="err"><?=implode("<br>", array_map('htmlspecialchars',$errors))?></div>
    <?php endif; ?>
    <form method="post">
      <input type="hidden" name="csrf_token" value="<?=htmlspecialchars($_SESSION['csrf_token'])?>">
      <input type="text" name="website" style="display:none">
      <input name="username" placeholder="Username" required>
      <input name="password" type="password" placeholder="Password" required>
      <div style="display:flex;gap:8px;align-items:center">
        <button type="submit">Login</button>
        <small style="color:#666">Attempts: <?=intval($_SESSION['login_attempts'] ?? 0)?></small>
      </div>
    </form>
    <p style="margin-top:10px;font-size:13px;color:#666">Need to create an admin? Use the register page (remove after use).</p>
  </div>
</body>
</html>
