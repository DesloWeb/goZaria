<?php
    /******************************************************
     * goZaria – USERS MANAGEMENT (Single File)
     * Features:
     * - DB Connection
     * - API Handlers (Fetch Users, Fetch User Activity)
     * - Frontend (Dashboard-style UI)
     * - Expand/collapse individual user activity
     * - Shows all user activity (orders + reservations)
     ******************************************************/
    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';

    if (isset($_GET['action'])) {

        // FETCH USERS
        if ($_GET['action'] === 'fetch') {
            $stmt = $pdo->query("SELECT * FROM users ORDER BY id DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            header('Content-Type: application/json');
            echo json_encode($rows);
            exit;
        }

        // FETCH USER ACTIVITY (using phone_number instead of user_id)
        if ($_GET['action'] === 'activity' && isset($_GET['phone'])) {

            $phone = $_GET['phone'];

            $stmt = $pdo->prepare("
                SELECT 'Order' AS type, o.id AS record_id, i.name AS item_name, o.order_type AS detail, o.created_at
                FROM orders o
                JOIN items i ON o.item_id = i.id
                WHERE o.phone = ?
                UNION ALL
                SELECT 'Reservation' AS type, r.id AS record_id, i.name AS item_name, r.order_type AS detail, r.created_at
                FROM reservations r
                JOIN items i ON r.item_id = i.id
                WHERE r.phone = ?
                ORDER BY created_at DESC
            ");

            $stmt->execute([$phone, $phone]);
            $activity = $stmt->fetchAll(PDO::FETCH_ASSOC);

            header('Content-Type: application/json');
            echo json_encode($activity);
            exit;
        }
    }

?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Manage Users - goZaria Admin</title>
  <link rel="stylesheet" href="admin/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body {
        background:#0f172a;
        color: white;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    .wrapper { padding: 25px; }
    h2 { margin-bottom: 20px; }
    .btn { padding: 10px 15px; border-radius:6px; cursor:pointer; border:none; }
    .btn-primary { background:#0099ff;color:white; }
    .btn-danger { background:#ff4444;color:white; }

    /* Table */
    .table-box { margin-top:20px; overflow-x:auto; }
    table { width:100%;  border-collapse: collapse; }
    table th, table td { padding:10px; border-bottom:1px solid #444; text-align:center; }
    /* table th { background:#222; } */

    /* Slide Panel */
    .activity-panel {
        /* background: #1b1b1b; */
        padding: 15px;
        margin-top: 5px;
        border-radius: 8px;
        display: none;
    }

    .activity-panel table {
        width: 100%;
        margin-top: 10px;
        border-collapse: collapse;
    }

    .activity-panel table th, .activity-panel table td {
        padding: 8px;
        border-bottom:1px solid #444;
        text-align:center;
    }

    .activity-panel table th { background:#222; }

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

        <h2>Manage Users</h2>

        <div class="table-box">
            <table id="usersTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Phone</th>
                        <th>Location</th>
                        <th>Date Created</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

    </div>
</div>

<script>
    $(()=> {
        // alert('working');

            function loadUsers() {
            $.get("admin_users.php?action=fetch", function(res) {
                let html = "";
                res.forEach(function(u) {
                    html += `
                        <tr class="user-row" data-user-phone="${u.phone_number}">
                            <td>${u.id}</td>
                            <td>${u.full_name}</td>
                            <td>${u.phone_number}</td>
                            <td>${u.location}</td>
                            <td>${u.created_at}</td>
                        </tr>
                        <tr class="activity-row" data-user-phone="${u.phone_number}">
                            <td colspan="5">
                                <div class="activity-panel" id="activity-${u.phone_number}"></div>
                            </td>
                        </tr>
                    `;
                });
                $("#usersTable tbody").html(html);
            });
        }

        loadUsers();

        // ---------------- USER ROW CLICK ----------------
        $("#usersTable").on("click", ".user-row", function() {
            let phone = $(this).data("user-phone");
            let panel = $("#activity-" + phone);

            if (panel.is(":visible")) {
                panel.slideUp();
                return;
            }

            $.get("admin_users.php?action=activity&phone=" + phone, function(res) {
                let html = `
                    <table style="background-color: grey">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Type</th>
                                <th>Item</th>
                                <th>Details</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                `;
                res.forEach(function(a, index) {
                    html += `
                        <tr>
                            <td>${index+1}</td>
                            <td>${a.type}</td>
                            <td>${a.item_name}</td>
                            <td>${a.detail}</td>
                            <td>${a.created_at}</td>
                        </tr>
                    `;
                });
                html += `</tbody></table>`;
                panel.html(html).slideDown();
            });
        });
        
    });
</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
