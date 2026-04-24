<aside class="sidebar" aria-label="Admin navigation">
      <div>
        <div class="brand">goZaria Admin</div>
        <div style="font-size:13px;color:#9fb8dc"><?=htmlspecialchars($_SESSION['admin_fullname'] ?? $_SESSION['admin_username'] ?? '')?></div>
      </div>

      <nav class="nav" role="navigation" aria-label="Main admin links">
        <a href="gz-admin_dashboard.php">Dashboard</a>
        <a href="admin-search.php">Search db</a>
        <a href="admin_items.php">Items (CRUD)</a>
        <a href="admin_orders.php">Orders (CRUD)</a>
        <a href="admin_reservations.php">Reservations</a>
        <a href="admin_users.php">Users</a>
        <a href="admin_reports.php">Reports</a>
        <a href="admin_contactus.php">Contact messages</a>
        <a href="admin_send_me.php">Send Me / Errands</a>
        <a href="admin_riders.php">Riders</a>
        <a href="admin_partners.php">Partners</a>
        <a href="admin_rideorders.php">Ride Orders</a>
        <a href="admin-settings.php">Settings</a>
      </nav>

      <div style="margin-top:auto">
        <a class="logout" href="admin-contrl/gz-admin_logout.php">Logout</a>
      </div>
</aside>

  