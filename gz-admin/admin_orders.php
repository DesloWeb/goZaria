<?php
    /******************************************************
     * goZaria – ORDERS CRUD (Single File)
     * Contains:
     * - DB Connection
     * - API Handlers (Create, Read, Update, Delete)
     * - Frontend (Dashboard-style UI)
     ******************************************************/

    // ------------------- DB CONNECTION -------------------
    session_start();

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';

    // ------------------- API HANDLERS --------------------
    if (isset($_GET['action'])) {
        header("Content-Type: application/json");

        // CREATE ORDER
        if ($_GET['action'] === "create") {

            $item_id      = $_POST["item_id"];
            $order_type   = $_POST["order_type"];
            $order_place  = $_POST["order_place"];
            $full_name    = $_POST["full_name"];
            $phone        = $_POST["phone"];
            $drop_location= $_POST["drop_location"];
            $quantity     = $_POST["quantity"];
            $total_price  = $_POST["total_price"];

            $stmt = $pdo->prepare("INSERT INTO orders 
                (item_id, order_type, order_place, full_name, phone, drop_location, quantity, total_price) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$item_id, $order_type, $order_place, $full_name, $phone, $drop_location, $quantity, $total_price]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // READ ORDERS
        if ($_GET['action'] === "fetch") {
            $stmt = $pdo->query("SELECT orders.*, items.name AS item_name 
                                FROM orders 
                                LEFT JOIN items ON items.id = orders.item_id
                                ORDER BY orders.id DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
        }

        // GET SINGLE ORDER
        if ($_GET['action'] === "get") {
            $id = $_GET["id"];
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE id=? LIMIT 1");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            exit;
        }

        // UPDATE ORDER
        if ($_GET['action'] === "update") {

            $id           = $_POST["id"];
            $item_id      = $_POST["item_id"];
            $order_type   = $_POST["order_type"];
            $order_place  = $_POST["order_place"];
            $full_name    = $_POST["full_name"];
            $phone        = $_POST["phone"];
            $drop_location= $_POST["drop_location"];
            $quantity     = $_POST["quantity"];
            $total_price  = $_POST["total_price"];
            $status       = $_POST["status"];

            $stmt = $pdo->prepare("UPDATE orders SET 
                item_id=?, order_type=?, order_place=?, full_name=?, phone=?, 
                drop_location=?, quantity=?, total_price=?, status=? 
                WHERE id=?");

            $stmt->execute([
                $item_id, $order_type, $order_place, $full_name, $phone,
                $drop_location, $quantity, $total_price, $status, $id
            ]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // DELETE ORDER
        if ($_GET['action'] === "delete") {
            $stmt = $pdo->prepare("DELETE FROM orders WHERE id=?");
            $stmt->execute([$_POST["id"]]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // ---------------- UPDATE STATUS ----------------
        if ($_GET['action'] === "status") {
            $id     = $_POST["id"];
            $status = $_POST["status"];

            $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
            $stmt->execute([$status, $id]);

            echo json_encode(["status" => "success"]);
            exit;    
        }
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Orders - goZaria Admin</title>
    <link rel="stylesheet" href="admin/styles.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    /* ===================== goZaria Admin UI ====================== */

    body {
        background:#0f172a;
        color: white;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }

    .wrapper {
        padding: 25px;
    }

    h2 {
        margin-bottom: 20px;
    }

    .btn {
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
        border: none;
    }

    .btn-primary { background: #0099ff; color:white; }
    .btn-danger  { background: #ff4444; color:white; }
    .btn-edit    { background: #ffa500; color:white; }

    /* Table */
    .table-box {
        margin-top: 20px;
        overflow-x: auto;
    }

    table {
        width: 100%;
        /* background: #1c1c1c; */
        border-collapse: collapse;
    }

    table th, table td {
        padding: 10px;
        border-bottom: 1px solid #444;
        text-align: center;
    }

    /* table th { background: #222; } */

    /* Slide Panel */
    .panel {
        background: #1c1c1b;
        padding: 20px;
        margin-top: 20px;
        border-radius: 8px;
        display: none;
        animation: fadeSlide .4s ease-in-out;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    input, textarea, select {
        width: 100%;
        padding: 10px;
        background: #000;
        color:white;
        border: 1px solid #444;
        border-radius: 5px;
        margin-bottom: 12px;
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
      position: fixed;
      box-sizing: border-box;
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

    <h2>Manage Orders</h2>

    <button style="display: none;" class="btn btn-primary" id="addBtn">+ Add New Order</button>

    <!-- ADD / EDIT FORM PANEL -->
    <div id="formPanel" class="panel">
        <h3 id="formTitle">Add Order</h3>

        <form id="orderForm">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="text" name="website" style="display:none">

            <input type="hidden" name="id" id="orderId">

            <label>Item</label>
            <select name="item_id" id="item_id" required></select>

            <label>Order Type</label>
            <input type="text" name="order_type" id="order_type" required>

            <label>Order Place</label>
            <textarea name="order_place" id="order_place"></textarea>

            <label>Full Name</label>
            <input type="text" name="full_name" id="full_name" required>

            <label>Phone</label>
            <input type="text" name="phone" id="phone" required>

            <label>Drop Location</label>
            <textarea name="drop_location" id="drop_location" required></textarea>

            <label>Quantity</label>
            <input type="number" name="quantity" id="quantity" required>

            <label>Total Price</label>
            <input type="number" step="0.01" name="total_price" id="total_price" required>

            <label>Status</label>
            <select name="status" id="status">
                <option value="pending">Pending</option>
                <option value="accepted">Accepted</option>
                <option value="completed">Completed</option>
                <option value="cancelled">Cancelled</option>
            </select>

            <button class="btn btn-primary" type="submit">Save Order</button>
            <button type="button" class="btn btn-danger" id="cancelForm">Cancel</button>
        </form>
    </div>

    <!-- TABLE PANEL -->
    <div class="table-box">
        <table id="ordersTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Item</th>
                    <th>Type</th>
                    <th>Name</th>
                    <th>Phone</th>
                    <th>Qty</th>
                    <th>Amount</th>
                    <th>Status</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

<script>

// Load items into select dropdown
function loadItemsDropdown() {
    $.get("admin_items.php?action=fetch", function(items) {
        let html = "";
        items.forEach(i => {
            html += `<option value="${i.id}">${i.name}</option>`;
        });
        $("#item_id").html(html);
    });
}
loadItemsDropdown();

// Load orders
function loadOrders() {
    $.get("admin_orders.php?action=fetch", function(res) {
        let html = "";
        res.forEach(function(row) {
            html += `
                <tr>
                    <td>${row.id}</td>
                    <td>${row.item_name}</td>
                    <td>${row.order_type}</td>
                    <td>${row.full_name}</td>
                    <td>${row.phone}</td>
                    <td>${row.quantity}</td>
                    <td>${row.total_price}</td>
                    <td>
                    <select onchange="updateStatus(${row.id}, this.value)">
                        <option ${row.status=='Pending'?'selected':''}>Pending</option>
                        <option ${row.status=='Accepted'?'selected':''}>Accepted</option>
                        <option ${row.status=='Completed'?'selected':''}>Completed</option>
                        <option ${row.status=='Cancelled'?'selected':''}>Cancelled</option>
                        <option ${row.status=='Rejected'?'selected':''}>Rejected</option>
                    </select>
                    </td>
                    <td>${row.created_at}</td>
                    <td>
                        <button style="display: none;" class="btn btn-edit" onclick="editOrder(${row.id})">Edit</button>
                        <button class="btn btn-danger" onclick="deleteOrder(${row.id})">Delete</button>
                    </td>
                </tr>
            `;
        });
        $("#ordersTable tbody").html(html);
    });
}
loadOrders();

// Show Add Form
$("#addBtn").click(function() {
    $("#formTitle").text("Add Order");
    $("#orderForm")[0].reset();
    $("#orderId").val("");
    $("#formPanel").slideDown();
});

// Hide Form
$("#cancelForm").click(function() {
    $("#formPanel").slideUp();
});

// Submit Form (Create / Update)
$("#orderForm").on("submit", function(e) {
    e.preventDefault();

    let id = $("#orderId").val();
    let action = id === "" ? "create" : "update";

    $.ajax({
        url: "admin_orders.php?action=" + action,
        type: "POST",
        data: $(this).serialize(),
        success: function() {
            refreshCSRF();
            loadOrders();
            $("#formPanel").slideUp();
        }
    });
});

// Edit Order
function editOrder(id) {
    $.get("admin_orders.php?action=get&id=" + id, function(row) {

        $("#formTitle").text("Edit Order");

        $("#orderId").val(row.id);
        $("#item_id").val(row.item_id);
        $("#order_type").val(row.order_type);
        $("#order_place").val(row.order_place);
        $("#full_name").val(row.full_name);
        $("#phone").val(row.phone);
        $("#drop_location").val(row.drop_location);
        $("#quantity").val(row.quantity);
        $("#total_price").val(row.total_price);
        $("#status").val(row.status);

        $("#formPanel").slideDown();
    });
}

// Delete
function deleteOrder(id) {
    if (!confirm("Delete this order?")) return;

    $.post("admin_orders.php?action=delete", { id: id }, function() {
        loadOrders();
    });
}

// STATUS UPDATE
function updateStatus(id, status) {
    $.post("admin_orders.php?action=status", {id, status}, function() {
        // Could show popup if needed
    });
}

</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
