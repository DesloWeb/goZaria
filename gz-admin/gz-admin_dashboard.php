<?php
  // dashboard.php
  require_once 'admin-contrl/db.php'; // load db
  require_once 'admin-contrl/middleware.php'; // ensures logged in and sets session
  include_once 'dbf/quick_stats_count.php';
  include_once 'dbf/recent_activity.php';
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard — goZaria</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<?php
  include_once 'admin-incl/admin_style.css';
?>
<style>
  .logout{
    display: block;
    text-align: center;
    width: 70px;
    margin-top: -17vh;
    font-size: 17px;
    padding: 5px;
  }
</style>
<body>
  <div class="wrap">
    
    <?php 
      include_once 'sidebar.php';
    ?>

    <main class="main">
      <div class="top">
        <h1 style="margin:0;font-size:20px">Dashboard</h1>
        <div style="font-size:14px;color:#556">Welcome back — <?=htmlspecialchars($_SESSION['admin_username'] ?? '')?></div>
      </div>

      <div class="cards">
        <div class="card">
          <strong>Quick stats</strong>

          <div class="stats-grid" style="margin-top:12px">
            <div class="stat-box">
              📦
              <strong><?= $total_items ?></strong>
              <br><small>Items</small>
            </div>

            <div class="stat-box">
              🛍️
              <strong><?= $total_orders ?></strong>
              <br><small>Orders</small>
            </div>

            <div class="stat-box">
              📅
              <strong><?= $pending_reservations ?></strong>
              <br><small>Pending Reserves</small>
            </div>

            <div class="stat-box">
              👥
              <strong><?= $total_users ?></strong>
              <br><small>Users</small>
            </div>

            <div class="stat-box">
              ✉️
              <strong><?= $unread_messages ?></strong>
              <br><small>Unread Messages</small>
            </div>
          </div>
        </div>

        <div class="card">
          <strong style="font-size:16px">Recent activity</strong>

          <div style="margin-top:12px; font-size:14px; color:#334">
            <?php if (empty($recent_activity)): ?>
              <div style="color:#556;">No recent activity yet.</div>
            <?php else: ?>
              <?php foreach ($recent_activity as $item): ?>
                <?php
                  $icon = "📌";
                  if ($item['type'] === 'order') $icon = "🛒";
                  if ($item['type'] === 'reservation') $icon = "📅";
                  // if ($item['type'] === 'message') $icon = "✉️";

                  $statusText = ucfirst($item['status']);
                  /* if ($item['type'] === 'message') {
                      $statusText = $item['status'] == 0 ? "Unread" : "Read";
                  } */

                  $timeAgo = time() - strtotime($item['created_at']);
                  if ($timeAgo < 60) $time = $timeAgo . "s ago";
                  elseif ($timeAgo < 3600) $time = floor($timeAgo / 60) . "m ago";
                  elseif ($timeAgo < 86400) $time = floor($timeAgo / 3600) . "h ago";
                  else $time = floor($timeAgo / 86400) . "d ago";
                ?>

                <div style="margin-bottom:10px; padding-bottom:10px; border-bottom:1px solid #eee">
                  <?= $icon ?> 
                  <strong><?= htmlspecialchars($item['title']) ?></strong>  
                  <span style="color:#666">— <?= $time ?></span><br>
                  <small style="color:#777">Status: <?= htmlspecialchars($statusText) ?></small>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>

      </div>

      <?php
        include_once 'dbf/createitem.php';
        include_once 'dbf/managereservations.php';
        include_once 'dbf/manageorders.php';
        include_once 'dbf/manageusers.php';
      ?>

      

      <section>
        <h2 style="margin-top:0">Quick actions</h2>
        <div class="quick-links">
            <button id="btnCreateItem" class="ql"><strong>Create Item</strong><small>Add product/place</small></button>
            <button id="btnManageReservations" class="ql"><strong>Manage Reservations</strong><small>Accept / Reject</small></button>
            <button id="btnManageOrders" class="ql"><strong>Manage Orders</strong><small>Accept / Reject</small></button>
            <button id="btnManageUsers" class="ql"><strong>Manage Users</strong><small>User Database</small></button>
        </div>
      </section>

    </main>
  </div>
</body>

<!-- <link rel="stylesheet" href="admin-incl/admin_style.css"> -->
<?php
  require_once 'dbf/csrf_header-ajax.php';
  include_once 'admin-incl/admin_scripts.php';
?>

</html>
