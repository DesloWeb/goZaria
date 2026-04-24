<?php
    /******************************************************
     * goZaria – ITEMS CRUD (Single File)
     * Contains:
     * - DB Connection
     * - API Handlers (Create, Read, Update, Delete)
     * - Frontend (Dashboard-style UI)
     ******************************************************/

    // ------------------- DB CONNECTION -------------------

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';
    require_once 'dbf/image_compressor.php'; 

    // ------------------- API HANDLERS --------------------
    if (isset($_GET['action'])) {
        header("Content-Type: application/json");

        // CREATE ITEM
        if ($_GET['action'] === "create") {
            $name        = $_POST["name"];
            $description = $_POST["description"];
            $price       = $_POST["price"];
            $place       = $_POST["place_name"];
            $location    = $_POST["location"];
            $category    = $_POST["category"];

            // IMAGE UPLOAD
            $img = "";
            if (!empty($_FILES["image"]["name"])) {
                $fileName = time() . "_" . basename($_FILES["image"]["name"]);
                $target = "../assets/items/" . $fileName;

                // Move uploaded file to temporary location first
                $tmpPath = $_FILES["image"]["tmp_name"];

                // Optimize and save to final destination
                if (optimize_image($tmpPath, $target)) {
                    $img = $target;
                } else {
                    // $img = ""; // fallback if optimization fails
                    echo '<script> alert("image upload error")</script>';
                }
            }

            $stmt = $pdo->prepare("INSERT INTO items (name, description, price, image_url, place_name, location, category)
                                VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $img, $place, $location, $category]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // READ ITEMS
        if ($_GET['action'] === "fetch") {
            $stmt = $pdo->query("SELECT * FROM items ORDER BY id DESC");
            $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
            echo json_encode($rows);
            exit;
        }

        // GET SINGLE ITEM
        if ($_GET['action'] === "get") {
            $id = $_GET["id"];
            $stmt = $pdo->prepare("SELECT * FROM items WHERE id=? LIMIT 1");
            $stmt->execute([$id]);
            echo json_encode($stmt->fetch(PDO::FETCH_ASSOC));
            exit;
        }

        // UPDATE ITEM
        if ($_GET['action'] === "update") {

            $id          = $_POST["id"] ?? null;
            $name        = $_POST["name"] ?? '';
            $description = $_POST["description"] ?? '';
            $price       = $_POST["price"] ?? 0;
            $place       = $_POST["place_name"] ?? '';
            $location    = $_POST["location"] ?? '';
            $category    = $_POST["category"] ?? '';

            if (!$id) {
                echo json_encode(["status" => "error", "message" => "Missing item ID"]);
                exit;
            }

            // OLD IMAGE
            $oldImage = $_POST["old_image"] ?? '';
            $img = $oldImage;

            // NEW IMAGE (optional)
            if (!empty($_FILES["image"]["name"])) {

                $fileName = time() . "_" . basename($_FILES["image"]["name"]);
                $target   = "../assets/items/" . $fileName;
                $tmpPath  = $_FILES["image"]["tmp_name"];

                if (!optimize_image($tmpPath, $target)) {
                    echo json_encode([
                        "status"  => "error",
                        "message" => "Image optimization failed"
                    ]);
                    exit;
                }

                // OPTIONAL: delete old image file
                if ($oldImage && file_exists($oldImage)) {
                    unlink($oldImage);
                }

                $img = $target;
            }

            // UPDATE DB
            $stmt = $pdo->prepare("
                UPDATE items SET
                    name = ?,
                    description = ?,
                    price = ?,
                    image_url = ?,
                    place_name = ?,
                    location = ?,
                    category = ?
                WHERE id = ?
            ");

            $stmt->execute([
                $name,
                $description,
                $price,
                $img,
                $place,
                $location,
                $category,
                $id
            ]);

            echo json_encode(["status" => "success"]);
            exit;
        }


            $stmt = $pdo->prepare("UPDATE items SET name=?, description=?, price=?, 
                    image_url=?, place_name=?, location=?, category=? WHERE id=?");
            $stmt->execute([$name, $description, $price, $img, $place, $location, $category, $id]);

            echo json_encode(["status" => "success"]);
            exit;
        }

        // DELETE ITEM
        if ($_GET['action'] === "delete") {
            $id = $_POST["id"];
            $stmt = $pdo->prepare("DELETE FROM items WHERE id=?");
            $stmt->execute([$id]);

            echo json_encode(["status" => "success"]);
            exit;
        }
    

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Manage Items - goZaria Admin</title>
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

    /* Slide Panels */
    .panel {
        background: #1b1b1b;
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

    input, select, textarea {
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
      left: 0;
      top: 0;
      box-sizing: border-box;
      bottom: 0;
  }
  .brand{
        font-weight:800;
        font-size:18px;
        margin-bottom:10px;
    }
   .nav{
        padding: 15px 0 20% 0;
    }
    .nav a{
        display:block;
        color:#cfe8ff;
        padding:7px 10px;
        border-radius:8px;
        text-decoration:none;
        margin-bottom:9px;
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

        <h2>Manage Items</h2>

    <button class="btn btn-primary" id="addBtn">+ Add New Item</button>

    <!-- ADD / EDIT FORM PANEL -->
    <div id="formPanel" class="panel">
        <h3 id="formTitle">Add Item</h3>

        <form id="itemForm" enctype="multipart/form-data">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
            <input type="text" name="website" style="display:none">

            <input type="hidden" name="id" id="itemId">
            <input type="hidden" name="old_image" id="oldImage">

            <label>Name</label>
            <input type="text" name="name" id="name" required>

            <label>Description</label>
            <textarea name="description" id="description" required></textarea>

            <label>Price</label>
            <input type="number" step="0.01" name="price" id="price" required>

            <label>Place Name</label>
            <input type="text" name="place_name" id="place_name" required>

            <label>Location</label>
            <input type="text" name="location" id="location" required>

            <label>Category</label>
            <input type="text" name="category" id="category" required>

            <label>Image</label>
            <input type="file" name="image" id="image">

            <br><br>
            <button class="btn btn-primary" type="submit">Save Item</button>
            <button type="button" class="btn btn-danger" id="cancelForm">Cancel</button>
        </form>
    </div>

    <!-- TABLE PANEL -->
    <div class="table-box">
        <table id="itemsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Photo</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Place</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

</div>

<script>

// ---------------- LOAD ITEMS ----------------
function loadItems() {
    $.get("admin_items.php?action=fetch", function(res) {
        let html = "";
        res.forEach(function(row) {
            html += `
                <tr>
                    <td>${row.id}</td>
                    <td><img src="../../assets/${row.image_url}" width="55" height="45" style="border-radius:5px"></td>
                    <td>${row.name}</td>
                    <td>${row.price}</td>
                    <td>${row.place_name}</td>
                    <td>${row.category}</td>
                    <td>${row.created_at}</td>
                    <td>
                        <button class="btn btn-edit" onclick="editItem(${row.id})">Edit</button>
                        <button class="btn btn-danger" onclick="deleteItem(${row.id})">Delete</button>
                    </td>
                </tr>
            `;
        });
        $("#itemsTable tbody").html(html);
    });
}

loadItems();


// ---------------- SHOW ADD FORM ----------------
$("#addBtn").click(function() {
    $("#formTitle").text("Add Item");
    $("#itemForm")[0].reset();
    $("#itemId").val("");
    $("#formPanel").slideDown();
});

// ---------------- HIDE FORM ----------------
$("#cancelForm").click(function() {
    $("#formPanel").slideUp();
});


// ---------------- SUBMIT CREATE / UPDATE ----------------
$("#itemForm").on("submit", function(e) {
    e.preventDefault();

    let id = $("#itemId").val();
    let action = id === "" ? "create" : "update";

    $.ajax({
        url: "admin_items.php?action=" + action,
        type: "POST",
        data: new FormData(this),
        contentType: false,
        processData: false,
        success: function(res) {
            refreshCSRF();
            loadItems();
            $("#formPanel").slideUp();
            //refresh page for next upload
            if (res.status === "success") {
                location.reload(); // 🔄 reload page
            } else {
                alert(res.message || "Action failed");
            }
        }
    });
});


// ---------------- EDIT ITEM ----------------
function editItem(id) {
    $.get("admin_items.php?action=get&id=" + id, function(row) {
        $("#formTitle").text("Edit Item");

        $("#itemId").val(row.id);
        $("#name").val(row.name);
        $("#description").val(row.description);
        $("#price").val(row.price);
        $("#place_name").val(row.place_name);
        $("#location").val(row.location);
        $("#category").val(row.category);
        $("#oldImage").val(row.image_url);

        $("#formPanel").slideDown();
    });
}


// ---------------- DELETE ITEM ----------------
function deleteItem(id) {
    if (!confirm("Delete this item?")) return;

    $.post("admin_items.php?action=delete", { id: id }, function(res) {
        loadItems();
    });
}

</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
