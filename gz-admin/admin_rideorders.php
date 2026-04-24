<?php
    /******************************************************
     * goZaria – RIDE ORDERS MANAGEMENT (Single File)
     * Features:
     * - DB Connection (PDO)
     * - API CRUD Handlers
     * - Dashboard-style UI
     ******************************************************/

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/middleware.php';

    /* ================= API HANDLERS ================= */
    if (isset($_GET['api'])) {
        header('Content-Type: application/json');

        /* FETCH */
        if ($_GET['api'] === 'fetch') {
            $stmt = $pdo->query("SELECT * FROM ride_order ORDER BY id DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
            exit;
        }

        /* CREATE */
        if ($_GET['api'] === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $sql = "INSERT INTO ride_order 
                (requester_name, requester_phone, requester_address, rider_name, rider_phone, rider_location, rider_vehicle, rider_description, rider_photo, status)
                VALUES (?,?,?,?,?,?,?,?,?,?)";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['requester_name'],
                $_POST['requester_phone'],
                $_POST['requester_address'],
                $_POST['rider_name'],
                $_POST['rider_phone'],
                $_POST['rider_location'],
                $_POST['rider_vehicle'],
                $_POST['rider_description'],
                $_POST['rider_photo'],
                $_POST['status']
            ]);
            echo json_encode(['success' => true]);
            exit;
        }

        /* UPDATE */
        if ($_GET['api'] === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $sql = "UPDATE ride_order SET
                requester_name=?, requester_phone=?, requester_address=?,
                rider_name=?, rider_phone=?, rider_location=?, rider_vehicle=?, rider_description=?, rider_photo=?, status=?
                WHERE id=?";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                $_POST['requester_name'],
                $_POST['requester_phone'],
                $_POST['requester_address'],
                $_POST['rider_name'],
                $_POST['rider_phone'],
                $_POST['rider_location'],
                $_POST['rider_vehicle'],
                $_POST['rider_description'],
                $_POST['rider_photo'],
                $_POST['status'],
                $_POST['id']
            ]);
            echo json_encode(['success' => true]);
            exit;
        }

        /* DELETE */
        if ($_GET['api'] === 'delete') {
            $stmt = $pdo->prepare("DELETE FROM ride_order WHERE id=?");
            $stmt->execute([$_GET['id']]);
            echo json_encode(['success' => true]);
            exit;
        }

        /* UPDATE STATUS ONLY */
        if ($_GET['api'] === 'update_status' && $_SERVER['REQUEST_METHOD'] === 'POST') {
            $stmt = $pdo->prepare("UPDATE ride_order SET status=? WHERE id=?");
            $stmt->execute([
                $_POST['status'],
                $_POST['id']
            ]);
            echo json_encode(['success' => true]);
            exit;
        }

    }
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Ride Orders</title>
    <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
    <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body {
        background:#0f172a;
        color:#fff;
        font-family: Arial, sans-serif;
    }
    .container { padding:20px; }
    h2 { margin-bottom:10px; }
    button {
        background:#2563eb;
        border:none;
        color:white;
        padding:8px 14px;
        cursor:pointer;
        border-radius:4px;
    }
    button.danger { background:#dc2626; }
    table {
        width:100%;
        border-collapse: collapse;
        margin-top:15px;
    }
    th, td {
        border:1px solid #1e293b;
        padding:8px;
        text-align:left;
    }
    th { background:#020617; }
    img { width:60px; border-radius:6px; }
    .form-box {
        display:none;
        background:#020617;
        padding:15px;
        margin-top:15px;
        border-radius:6px;
    }
    input, textarea, select {
        width:100%;
        padding:7px;
        margin:6px 0;
        background:#020617;
        color:white;
        border:1px solid #334155;
    }
    .actions button { margin-right:5px; }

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

    <h2>🚴 Ride Orders</h2>
    <button style="display: none;" onclick="openForm()">+ Add Ride Order</button>

    <!-- FORM -->
    <div class="form-box" id="formBox">
        <h3 id="formTitle">Add Ride Order</h3>
        <input type="hidden" id="id">
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(csrf_token()) ?>">
        <input type="text" name="website" style="display:none">

        <input id="requester_name" placeholder="Requester Name">
        <input id="requester_phone" placeholder="Requester Phone">
        <input id="requester_address" placeholder="Requester Address">

        <input id="rider_name" placeholder="Rider Name">
        <input id="rider_phone" placeholder="Rider Phone">
        <input id="rider_location" placeholder="Rider Location">
        <input id="rider_vehicle" placeholder="Rider Vehicle">
        <textarea id="rider_description" placeholder="Rider Description"></textarea>
        <input id="rider_photo" placeholder="Rider Photo URL">

        <select id="status">
            <option value="pending">Pending</option>
            <option value="accepted">Accepted</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
        </select>

        <button onclick="save()">Save</button>
        <button class="danger" onclick="closeForm()">Cancel</button>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
        <tr>
            <th>Requester</th>
            <th>Phone</th>
            <th>Rider</th>
            <th>Vehicle</th>
            <th>Status</th>
            <th>Photo</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody id="data"></tbody>
    </table>
</div>

<script>
const api = 'admin_rideorders.php?api=';

function fetchData() {
    fetch(api + 'fetch')
        .then(res => res.json())
        .then(data => {
            let html = '';
            data.forEach(r => {
                html += `
                <tr>
                    <td>${r.requester_name}</td>
                    <td>${r.requester_phone}</td>
                    <td>${r.rider_name} ${r.rider_location}</td>
                    <td>${r.rider_vehicle || '-'}</td>
                    <td>
                        <select onchange="updateStatus(${r.id}, this.value)">
                            <option value="pending" ${r.status==='pending'?'selected':''}>Pending</option>
                            <option value="accepted" ${r.status==='accepted'?'selected':''}>Accepted</option>
                            <option value="completed" ${r.status==='completed'?'selected':''}>Completed</option>
                            <option value="cancelled" ${r.status==='cancelled'?'selected':''}>Cancelled</option>
                        </select>
                    </td>

                    <td><img src="${r.rider_photo}"></td>
                    <td class="actions">
                        <button style="display: none;" onclick='edit(${JSON.stringify(r)})'>Edit</button>
                        <button class="danger" onclick='del(${r.id})'>Delete</button>
                    </td>
                </tr>`;
            });
            document.getElementById('data').innerHTML = html;
        });
}
fetchData();

function openForm() {
    document.getElementById('formBox').style.display = 'block';
    document.getElementById('formTitle').innerText = 'Add Ride Order';
}

function closeForm() {
    document.getElementById('formBox').style.display = 'none';
    document.querySelectorAll('#formBox input, textarea').forEach(i => i.value = '');
}

function edit(r) {
    openForm();
    document.getElementById('formTitle').innerText = 'Edit Ride Order';
    for (let k in r) if (document.getElementById(k)) document.getElementById(k).value = r[k];
}

function save() {
    const fd = new FormData();
    document.querySelectorAll('#formBox input, textarea, select')
        .forEach(el => fd.append(el.id, el.value));

    fetch(api + (id.value ? 'update' : 'create'), { method:'POST', body:fd })
        .then(() => { closeForm(); fetchData(); });
}

function del(id) {
    if (!confirm('Delete this ride order?')) return;
    fetch(api + 'delete&id=' + id)
        .then(() => fetchData());
}

function updateStatus(id, status) {
    const fd = new FormData();
    fd.append('id', id);
    fd.append('status', status);

    fetch(api + 'update_status', {
        method: 'POST',
        body: fd
    }).then(() => {
        // optional: refresh data
        fetchData();
        refreshCSRF();
    });
}

</script>

<?php require_once 'dbf/csrf_header-ajax.php'; ?>
</body>
</html>
