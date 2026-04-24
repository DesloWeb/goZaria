<?php

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';

    /* ===================== API ===================== */
    if (isset($_POST['action'])) {

        // SAVE SETTINGS
        if ($_POST['action'] === 'save_settings') {
            foreach ($_POST['settings'] as $key => $value) {
                $stmt = $pdo->prepare("
                    INSERT INTO settings (setting_key, setting_value)
                    VALUES (?, ?)
                    ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
                ");
                $stmt->execute([$key, trim($value)]);
            }
            echo json_encode(['status' => 'success']);
            exit;
        }
    }

    /* ===================== FETCH SETTINGS ===================== */
    $settings = [];
    $stmt = $pdo->query("SELECT * FROM settings");
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $settings[$row['setting_key']] = $row['setting_value'];
    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8" />
    <title>Admin Settings</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body {
        background:#0f172a;
        color:#fff;
        font-family:system-ui;
    }
    .container {
        max-width:1000px;
        margin:auto;
        padding:20px;
    }
    .card {
        background:#020617;
        padding:20px;
        border-radius:10px;
        margin-bottom:25px;
    }
    h2 { margin-bottom:15px; }
    label { display:block; margin-top:10px; font-size:14px; }
    input, select {
        width:100%;
        padding:10px;
        border-radius:6px;
        border:none;
        margin-top:5px;
    }
    button {
        background:#22c55e;
        color:#000;
        padding:12px 20px;
        border:none;
        border-radius:6px;
        cursor:pointer;
        margin-top:15px;
    }
    button.danger {
        background:#ef4444;
        color:#fff;
    }

    /* ====== SIDEBAR LAYOUT FIX ====== */

  .page-container {
      display: flex;
      min-height: 100vh;
  }

  /* Sidebar force style */
  .sidebar {
      width: 260px;
      background:#0b1530;
      border-right: 1px solid #222;
      padding: 20px;
      box-sizing: border-box;
      position: fixed;
      left: 0;
      top: 0;
      bottom: 0;
  }
  .brand{
        font-weight:800;
        font-size:18px;
        margin-bottom:10px;
    }
    .nav{
      margin: 15px 0 20% 0;
    }
    .nav a{
        display:block;
        color:#cfe8ff;
        padding:7px 10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:6px;
    }
    .nav a:hover{
        background:rgba(255,255,255,0.04);
    }
        .logout{background:transparent;
        border:1px solid rgba(255,255,255,0.08);
        padding:8px;
        border-radius:8px;
        color:#cfe8ff;
        text-decoration:none;
    }
    @media (max-width:900px){
      .wrap{
        flex-direction:column;
    }
      .sidebar{
        width:100%;
        height:auto;
        position:relative;
        display:flex;
        flex-direction:row;
        overflow:auto;
        padding:10px;
    }
      .sidebar .brand{
        display:none;
    }
      .nav{
        display:flex;
        gap:8px;
    }
      .nav a{
        white-space:nowrap;
    }
      .main{
        padding:12px;
    }
    }

  .main-content {
      margin-left: 260px;
      padding: 25px;
      width: calc(100% - 260px);
  }
</style>
<body>

    <div class="page-container">

        <?php include_once 'sidebar.php'; ?>

        <div class="main-content">

    <h1>⚙️ System Settings</h1>

    <form id="settingsForm">
        
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <input type="text" name="website" style="display:none">
    <!-- GENERAL -->
    <div class="card">
    <h2>General Settings</h2>
    <label>App Name</label>
    <input name="settings[app_name]" value="<?= $settings['app_name'] ?>">

    <label>Support Phone</label>
    <input name="settings[support_phone]" value="<?= $settings['support_phone'] ?>">

    <label>Support Email</label>
    <input name="settings[support_email]" value="<?= $settings['support_email'] ?>">

    <label>Currency</label>
    <input name="settings[currency]" value="<?= $settings['currency'] ?>">
    </div>

    <!-- ORDER RULES -->
    <div class="card">
    <h2>Orders & Reservations</h2>
    <label>Default Order Status</label>
    <select name="settings[default_order_status]">
    <option <?= $settings['default_order_status']=='pending'?'selected':'' ?>>pending</option>
    <option <?= $settings['default_order_status']=='completed'?'selected':'' ?>>completed</option>
    </select>

    <label>Minimum Deposit (%)</label>
    <input type="number" name="settings[min_deposit_percent]" value="<?= $settings['min_deposit_percent'] ?>">
    </div>

    <!-- FEATURES -->
    <div class="card">
    <h2>Features Control</h2>
    <label>Enable Riders</label>
    <select name="settings[enable_riders]">
    <option value="on" <?= $settings['enable_riders']=='on'?'selected':'' ?>>ON</option>
    <option value="off" <?= $settings['enable_riders']=='off'?'selected':'' ?>>OFF</option>
    </select>

    <label>Enable Partners</label>
    <select name="settings[enable_partners]">
    <option value="on" <?= $settings['enable_partners']=='on'?'selected':'' ?>>ON</option>
    <option value="off" <?= $settings['enable_partners']=='off'?'selected':'' ?>>OFF</option>
    </select>
    </div>

    <button type="submit" style="display: block; margin: 10px auto; width: 50%">💾 Save Settings</button>
    </form>
    <br><br>

    <!-- ADMIN UTILITIES -->
    <div class="card">
    <h2>Danger Zone</h2>
    <button class="danger" onclick="reseed()">♻️ Reseed Database</button>
    </div>

    </div>

    <script>
        document.getElementById('settingsForm').onsubmit = async e => {
            e.preventDefault();
            let form = new FormData(e.target);
            form.append('action','save_settings');

            let res = await fetch('', {method:'POST', body:form});
            alert('Settings Saved');
        };


        function reseed(){
            if(!confirm('⚠️ This will RESET ALL DATA and insert fresh demo data.\nContinue?')) return;

            let f = new FormData();
            f.append('confirm','YES_RESEED');

            fetch('admin-contrl/dev_reseed.php', {
                method: 'POST',
                body: f
            })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success'){
                    alert('✅ ' + data.message);
                    location.reload();
                    refreshCSRF();
                } else {
                    alert('❌ ' + data.message);
                }
            })
            .catch(() => alert('❌ Reseed failed'));
        }

    </script>

    <?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
