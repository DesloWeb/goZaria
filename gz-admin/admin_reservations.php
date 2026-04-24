<?php
    /******************************************************
     * goZaria – RESERVATIONS CRUD (Single File)
     * Contains:
     * - DB Connection
     * - API Handlers (Create, Read, Update, Delete, Status Update)
     * - Frontend (Dashboard-style UI)
     ******************************************************/

    // ------------------- DB CONNECTION -------------------
    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';

    // ------------------- API HANDLERS --------------------
    if (isset($_GET['action'])) {
        header("Content-Type: application/json");

        // ---------------- FETCH ITEMS FOR DROPDOWN ----------------
        if ($_GET['action'] === "fetch_items") {
            $stmt = $pdo->query("SELECT id, name FROM items ORDER BY name ASC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
        }

        // ---------------- CREATE RESERVATION ----------------
        if ($_GET['action'] === "create") {
            $item_id       = $_POST["item_id"];
            $order_type    = $_POST["order_type"];
            $order_place   = $_POST["order_place"];
            $full_name     = $_POST["full_name"];
            $phone         = $_POST["phone"];
            $location      = $_POST["location"];
            $plates        = $_POST["plates"];
            $total_price   = $_POST["total_price"];
            $deposit       = $_POST["deposit_amount"];

            $stmt = $pdo->prepare("INSERT INTO reservations 
                (item_id, order_type, order_place, full_name, phone, location, plates, total_price, deposit_amount)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");

            $stmt->execute([
                $item_id, $order_type, $order_place, $full_name, $phone,
                $location, $plates, $total_price, $deposit
            ]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // ---------------- FETCH ALL RESERVATIONS ----------------
        if ($_GET['action'] === "fetch") {
            $stmt = $pdo->query("SELECT r.*, i.name AS item_name 
                FROM reservations r
                LEFT JOIN items i ON r.item_id = i.id
                ORDER BY r.id DESC");

            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
        }

        // ---------------- GET SINGLE RECORD ----------------
        if ($_GET['action'] === "get") {
            $id = $_GET["id"];
            $stmt = $pdo->prepare(
                "SELECT r.*, i.name AS item_name 
                FROM reservations r
                LEFT JOIN items i ON r.item_id=i.id
                WHERE r.id=? LIMIT 1"
            );
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            exit;
        }

        // ---------------- UPDATE RESERVATION ----------------
        if ($_GET['action'] === "update") {
            $id           = $_POST["id"];
            $item_id      = $_POST["item_id"];
            $order_type   = $_POST["order_type"];
            $order_place  = $_POST["order_place"];
            $full_name    = $_POST["full_name"];
            $phone        = $_POST["phone"];
            $location     = $_POST["location"];
            $plates       = $_POST["plates"];
            $total_price  = $_POST["total_price"];
            $deposit      = $_POST["deposit_amount"];

            $stmt = $pdo->prepare("UPDATE reservations SET 
                item_id=?, order_type=?, order_place=?, full_name=?, phone=?, 
                location=?, plates=?, total_price=?, deposit_amount=? 
                WHERE id=?");

            $stmt->execute([
                $item_id, $order_type, $order_place, $full_name, $phone,
                $location, $plates, $total_price, $deposit, $id
            ]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // ---------------- DELETE RESERVATION ----------------
        if ($_GET['action'] === "delete") {
            $id = $_POST["id"];
            $stmt = $pdo->prepare("DELETE FROM reservations WHERE id=?");
            $stmt->execute([$id]);
            echo json_encode(["status" => "success"]);
            exit;
        }

        // ---------------- UPDATE STATUS ----------------
        if ($_GET['action'] === "status") {
            $id     = $_POST["id"];
            $status = $_POST["status"];

            $stmt = $pdo->prepare("UPDATE reservations SET status=? WHERE id=?");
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
  <title>Manage Reservations - goZaria Admin</title>
  <link rel="stylesheet" href="admin/styles.css">
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
<style>
    body {
        background:#0f172a;
        color: white;
        font-family: Arial, sans-serif;
        margin: 0; padding: 0;
    }

    .wrapper { padding: 25px; }
    h2 { margin-bottom: 20px; }

    .btn {
        padding: 10px 15px;
        border-radius: 6px;
        cursor: pointer;
        border: none;
    }

    .btn-primary { background:#0099ff; color:white; }
    .btn-danger  { background:#ff4444; color:white; }
    .btn-edit    { background:#ffa500; color:white; }
    .btn-status  { background:#4caf50; color:white; }

    .table-box { margin-top:20px; overflow-x:auto; }

    table {
        width:100%;
        /* background:#1c1c1c; */
        border-collapse:collapse;
    }

    th, td {
        padding:10px;
        border-bottom:1px solid #444;
        text-align: center;
    }

    /* th { background:#222; } */

    /* Slide Form Panel */
    .panel {
        background:#1b1b1b;
        padding:20px;
        margin-top:20px;
        border-radius:8px;
        display:none;
        animation: fadeSlide .4s ease-in-out;
    }

    @keyframes fadeSlide {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }

    input, select, textarea {
        width:100%;
        padding:10px;
        background:#000;
        color:white;
        border:1px solid #444;
        border-radius:5px;
        margin-bottom:12px;
        text-align: center;
        background: #1c1c1c;
        border: 0;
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
            padding: 7px 10px;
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
</head>

<body>

<div class="page-container">

    <?php include_once 'sidebar.php'; ?>

    <div class="main-content">
<h2>Manage Reservations</h2>

<button style="display: none;" class="btn btn-primary" id="addBtn">+ Add Reservation</button>

<!-- ADD/EDIT FORM -->
<div id="formPanel" class="panel">
    <h3 id="formTitle">Add Reservation</h3>

    <form id="reservationForm">

        <input type="hidden" name="id" id="resId">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <input type="text" name="website" style="display:none">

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

        <label>Location</label>
        <input type="text" name="location" id="location" required>

        <label>Plates</label>
        <input type="number" name="plates" id="plates" required>

        <label>Total Price</label>
        <input type="number" step="0.01" name="total_price" id="total_price" required>

        <label>Deposit Amount</label>
        <input type="number" step="0.01" name="deposit_amount" id="deposit_amount" required>

        <button class="btn btn-primary" type="submit">Save</button>
        <button type="button" class="btn btn-danger" id="cancelForm">Cancel</button>

    </form>
</div>

<!-- TABLE -->
<div class="table-box">
<table id="resTable">
    <thead>
        <tr>
            <th>#</th>
            <th>Item</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Plates</th>
            <th>Total</th>
            <th>Deposit</th>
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

// LOAD ITEMS FOR DROPDOWN
function loadItems() {
    $.get("admin_reservations.php?action=fetch_items", function(res) {
        let list = "<option value=''>Select Item</option>";
        res.forEach(row => {
            list += `<option value="${row.id}">${row.name}</option>`;
        });
        $("#item_id").html(list);
    });
}
loadItems();

// LOAD RESERVATIONS
function loadReservations() {
    $.get("admin_reservations.php?action=fetch", function(res) {
        let html = "";
        res.forEach(row => {
            html += `
            <tr>
                <td>${row.id}</td>
                <td>${row.item_name}</td>
                <td>${row.full_name}</td>
                <td>${row.phone}</td>
                <td>${row.plates}</td>
                <td>${row.total_price}</td>
                <td>${row.deposit_amount}</td>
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
                    <button style="display: none;" class="btn btn-edit" onclick="editRes(${row.id})">Edit</button>
                    <button class="btn btn-danger" onclick="deleteRes(${row.id})">Delete</button>
                </td>
            </tr>`;
        });

        $("#resTable tbody").html(html);
    });
}
loadReservations();


// SHOW ADD FORM
$("#addBtn").click(() => {
    $("#formTitle").text("Add Reservation");
    $("#reservationForm")[0].reset();
    $("#resId").val("");
    $("#formPanel").slideDown();
});

// HIDE FORM
$("#cancelForm").click(() => $("#formPanel").slideUp());

// SUBMIT CREATE/UPDATE
$("#reservationForm").on("submit", function(e) {
    e.preventDefault();

    let id = $("#resId").val();
    let action = id === "" ? "create" : "update";

    $.post("admin_reservations.php?action=" + action, $(this).serialize(), function() {
        loadReservations();
        refreshCSRF();
        $("#formPanel").slideUp();
    });
});

// EDIT
function editRes(id) {
    $.get("admin_reservations.php?action=get&id=" + id, function(row) {
        
        $("#formTitle").text("Edit Reservation");

        $("#resId").val(row.id);
        $("#item_id").val(row.item_id);
        $("#order_type").val(row.order_type);
        $("#order_place").val(row.order_place);
        $("#full_name").val(row.full_name);
        $("#phone").val(row.phone);
        $("#location").val(row.location);
        $("#plates").val(row.plates);
        $("#total_price").val(row.total_price);
        $("#deposit_amount").val(row.deposit_amount);

        $("#formPanel").slideDown();
    });
}

// DELETE
function deleteRes(id) {
    if (!confirm("Delete this reservation?")) return;

    $.post("admin_reservations.php?action=delete", {id:id}, function() {
        loadReservations();
    });
}

// STATUS UPDATE
function updateStatus(id, status) {
    $.post("admin_reservations.php?action=status", {id, status}, function() {
        // Could show popup if needed
    });
}

</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
