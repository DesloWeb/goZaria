<?php
    /******************************************************
     * goZaria – CONTACT MANAGEMENT (Single File)
     * Features:
     * - DB Connection
     * - API Handlers (Fetch All, Create, Update, Delete)
     * - Admin Dashboard UI Styling
     * - Modal forms for Add/Edit
     * - AJAX-powered interactions
     ******************************************************/

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/db.php';

    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }

    /* ==========================
    CSRF + Honeypot (INLINE)
    ========================== */

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    function verify_csrf($token): bool {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    function verify_honeypot($value): bool {
        return empty($value); // must be empty
    }

    $writeActions = ['create', 'update', 'delete'];

    $action =
        $_POST['action'] ??
        $_GET['action'] ??
        null;

    if ($action && in_array($action, $writeActions, true)) {

        $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $honeypot  = $_SERVER['HTTP_X_HONEYPOT'] ?? '';

        if (!verify_csrf($csrfToken)) {
            echo json_encode(['success' => false, 'message' => 'Invalid CSRF token']);
            exit;
        }

        if (!verify_honeypot($honeypot)) {
            echo json_encode(['success' => false, 'message' => 'Bot detected']);
            exit;
        }
    }

    /* ---------------------------
        API HANDLERS
    ---------------------------- */

    // Get all contacts
    if (isset($_GET['action']) && $_GET['action'] === 'fetch_all') {
        $q = $pdo->query("SELECT * FROM contact_us ORDER BY id DESC");
        echo json_encode($q->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }

    // Create new contact
    if (isset($_POST['action']) && $_POST['action'] === 'create') {
        $stmt = $pdo->prepare("INSERT INTO contact_us(full_name, phone, email, message)
                            VALUES (?, ?, ?, ?)");
        $ok = $stmt->execute([$_POST['full_name'], $_POST['phone'], $_POST['email'], $_POST['message']]);

        echo json_encode(['success' => $ok]);
        exit;
    }

    // Update contact
    if (isset($_POST['action']) && $_POST['action'] === 'update') {
        $stmt = $pdo->prepare("UPDATE contact_us
                            SET full_name=?, phone=?, email=?, message=?
                            WHERE id=?");
        $ok = $stmt->execute([
            $_POST['full_name'],
            $_POST['phone'],
            $_POST['email'],
            $_POST['message'],
            $_POST['id']
        ]);

        echo json_encode(['success' => $ok]);
        exit;
    }

    // Delete contact
    if (isset($_POST['action']) && $_POST['action'] === 'delete') {
        $stmt = $pdo->prepare("DELETE FROM contact_us WHERE id=?");
        $ok = $stmt->execute([$_POST['id']]);

        echo json_encode(['success' => $ok]);
        exit;
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Messages – goZaria Admin</title>
    <link rel="stylesheet" href="admin-assets/style.css">
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    /* Dashboard layout styling */
    body {
        margin:0;
        font-family: Arial, sans-serif;
        background:#0f172a;
        color:#fff;
        display:flex;
    }

    .main {
        flex:1;
        padding:20px;
    }

    .table {
        width:99%;
        border-collapse:collapse;
        margin-top:20px;
    }
    .table th, .table td {
        border:1px solid #334155;
        padding:10px;
        font-size:14px;
    }
    .table th {
        background:#1e293b;
    }
    .btn {
        padding:7px 12px;
        cursor:pointer;
        border:none;
        border-radius:4px;
    }
    .btn-primary { background:#3b82f6; color:white; }
    .btn-danger { background:#ef4444; color:white; }
    .btn-warning { background:#f59e0b; color:white; }

    /* Modal */
    .modal-bg {
        display:none;
        position:fixed;
        top:0; left:0;
        width:100%; height:100%;
        background:rgba(0,0,0,0.6);
        justify-content:center; align-items:center;
    }
    .modal-box {
        background:#1e293b;
        width:400px;
        padding:20px;
        border-radius:6px;
    }
    .modal-box input, .modal-box textarea {
        width:100%;
        padding:8px;
        margin:6px 0;
        border:none;
        background:#334155;
        color:white;
    }
    .modal-box h3 {
        margin-top:0;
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
<script>
  const CSRF_TOKEN = "<?= $_SESSION['csrf_token'] ?>";
</script>

<body>

<div class="main">

<div class="page-container">

    <?php include_once 'sidebar.php'; ?>

    <div class="main-content">

<h2>Contact Messages</h2>
<button style="display: none;" class="btn btn-primary" onclick="openCreateModal()">+ Add New</button>

<!-- Table -->
<table class="table" id="contactTable">
    <thead>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Message</th>
            <th>Created</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody></tbody>
</table>

</div>

<!-- Create/Edit Modal -->
<div class="modal-bg" id="modalBg">
  <div class="modal-box">
      <h3 id="modalTitle">New Contact</h3>
        <input type="text" name="company_site" tabindex="-1" autocomplete="off" style="display:none">

      <input type="hidden" id="contactId">

      <label>Full Name</label>
      <input type="text" id="full_name">

      <label>Phone</label>
      <input type="text" id="phone">

      <label>Email</label>
      <input type="text" id="email">

      <label>Message</label>
      <textarea id="message" rows="5"></textarea>

      <br><br>
      <button class="btn btn-primary" onclick="saveContact()">Save</button>
      <button class="btn btn-danger" onclick="closeModal()">Close</button>
  </div>
</div>

<script>
    
    /* ==========================
    Global Fetch Wrapper
    ========================== */
    const _fetch = window.fetch;
    window.fetch = function (url, options = {}) {
        options.headers = options.headers || {};
        options.headers['X-CSRF-TOKEN'] = CSRF_TOKEN;
        options.headers['X-HONEYPOT'] = ''; // must remain empty
        return _fetch(url, options);
    };


// Fetch all records
function loadContacts() {
    fetch("admin_contactus.php?action=fetch_all")
    .then(r => r.json())
    .then(data => {
        let rows = "";
        data.forEach(c => {
            rows += `
            <tr>
                <td>${c.id}</td>
                <td>${c.full_name}</td>
                <td>${c.phone}</td>
                <td>${c.email}</td>
                <td>${c.message}</td>
                <td>${c.created_at}</td>
                <td>
                    <button style="display: none;" class="btn btn-warning" onclick="openEditModal(${c.id}, '${c.full_name}', '${c.phone}', '${c.email}', \`${c.message}\`)">Edit</button>
                    <button class="btn btn-danger" onclick="deleteContact(${c.id})">Delete</button>
                </td>
            </tr>`;
        });
        document.querySelector("#contactTable tbody").innerHTML = rows;
    });
}

loadContacts();

// Open create modal
function openCreateModal() {
    document.getElementById("modalTitle").innerText = "New Contact";
    document.getElementById("contactId").value = "";
    document.getElementById("full_name").value = "";
    document.getElementById("phone").value = "";
    document.getElementById("email").value = "";
    document.getElementById("message").value = "";
    document.getElementById("modalBg").style.display = "flex";
}

// Open edit modal
function openEditModal(id, fullname, phone, email, message) {
    document.getElementById("modalTitle").innerText = "Edit Contact";
    document.getElementById("contactId").value = id;
    document.getElementById("full_name").value = fullname;
    document.getElementById("phone").value = phone;
    document.getElementById("email").value = email;
    document.getElementById("message").value = message;
    document.getElementById("modalBg").style.display = "flex";
}

// Close modal
function closeModal() {
    document.getElementById("modalBg").style.display = "none";
}

// Save (create or update)
function saveContact() {
    const id = document.getElementById("contactId").value;
    const formData = new FormData();

    formData.append("full_name", document.getElementById("full_name").value);
    formData.append("phone", document.getElementById("phone").value);
    formData.append("email", document.getElementById("email").value);
    formData.append("message", document.getElementById("message").value);

    if (id === "") {
        formData.append("action", "create");
    } else {
        formData.append("action", "update");
        formData.append("id", id);
    }

    fetch("admin_contactus.php", { method: "POST", body: formData })
    .then(r => r.json())
    .then(() => {
        closeModal();
        loadContacts();
        refreshCSRF();
    });
}

// Delete
function deleteContact(id) {
    if (!confirm("Delete this message?")) return;

    const fd = new FormData();
    fd.append("action", "delete");
    fd.append("id", id);

    fetch("admin_contactus.php", { method:"POST", body:fd })
    .then(r => r.json())
    .then(() => loadContacts());
}
</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
