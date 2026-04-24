<?php
  /******************************************************
   * goZaria – SEND ME MANAGEMENT (Single File)
   * Features:
   * - DB Connection
   * - API Handlers (Create, Read, Update, Delete)
   * - Admin Dashboard-compatible UI
   * - Displays data from send_me table
   ******************************************************/

  session_start();
  require_once 'admin-contrl/db.php';
  require_once 'admin-contrl/auth_check.php';

  // ===================== API HANDLER =====================
  if (isset($_GET['api'])) {
      header('Content-Type: application/json');

      // FETCH ALL
      if ($_GET['api'] === 'fetch') {
          $stmt = $pdo->query("SELECT * FROM send_me ORDER BY created_at DESC");
          echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
          exit;
      }

      // CREATE
      if ($_GET['api'] === 'create' && $_SERVER['REQUEST_METHOD'] === 'POST') {
          $sql = "INSERT INTO send_me
          (sender_name,sender_phone,sender_address,errand_message,partner_name,partner_phone,partner_location,partner_description,partner_photo,status)
          VALUES (:sender_name,:sender_phone,:sender_address,:errand_message,:partner_name,:partner_phone,:partner_location,:partner_description,:partner_photo,:status)";

          $stmt = $pdo->prepare($sql);
          $stmt->execute([
              ':sender_name' => $_POST['sender_name'],
              ':sender_phone' => $_POST['sender_phone'],
              ':sender_address' => $_POST['sender_address'],
              ':errand_message' => $_POST['errand_message'] ?? null,
              ':partner_name' => $_POST['partner_name'],
              ':partner_phone' => $_POST['partner_phone'],
              ':partner_location' => $_POST['partner_location'],
              ':partner_description' => $_POST['partner_description'] ?? null,
              ':partner_photo' => $_POST['partner_photo'],
              ':status' => $_POST['status'] ?? 'pending'
          ]);

          echo json_encode(['success' => true]);
          exit;
      }

      // UPDATE STATUS
      if ($_GET['api'] === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
          $stmt = $pdo->prepare("UPDATE send_me SET status = :status WHERE id = :id");
          $stmt->execute([
              ':status' => $_POST['status'],
              ':id' => (int)$_POST['id']
          ]);
          echo json_encode(['success' => true]);
          exit;
      }

      // DELETE
      if ($_GET['api'] === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
          $stmt = $pdo->prepare("DELETE FROM send_me WHERE id = :id");
          $stmt->execute([':id' => (int)$_POST['id']]);
          echo json_encode(['success' => true]);
          exit;
      }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Send Me | goZaria Admin</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body{margin:0;font-family:Inter,Arial;background:#0f172a;color:#e5e7eb}
    .sidebar{width:240px;position:fixed;top:0;bottom:0;background:#020617;padding:20px}
    .main{margin-left:260px;padding:24px}
    .brand{font-size:20px;font-weight:700;color:#38bdf8}
    table{width:100%;border-collapse:collapse;margin-top:20px}
    th,td{padding:10px;border-bottom:1px solid #1e293b;font-size:14px;vertical-align:top}
    th{text-align:left;color:#93c5fd}
    select,button{background:#020617;color:#e5e7eb;border:1px solid #1e293b;padding:6px;border-radius:6px}
    button{cursor:pointer}
    .status-pending{color:#facc15}
    .status-accepted{color:#22c55e}
    .status-completed{color:#38bdf8}
    .status-cancelled{color:#ef4444}
    img{border-radius:6px}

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
  <h2>Send Me Requests</h2>
  <table>
    <thead>
      <tr>
        <th>ID</th>
        <th>Sender</th>
        <th>Partner</th>
        <th>Errand</th>
        <th>Status</th>
        <th>Photo</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody id="data"></tbody>
  </table>
</main>

<script>
function loadData(){
 fetch('?api=fetch')
 .then(r=>r.json())
 .then(rows=>{
   let html='';
   rows.forEach(r=>{
     html+=`<tr>
       <td><b>${r.id}</td>
       <td><b>${r.sender_name}</b><br>${r.sender_phone}<br>${r.sender_address}</td>
       <td><b>${r.partner_name}</b><br>${r.partner_phone}<br>${r.partner_location}</td>
       <td>${r.errand_message ?? ''}</td>
       <td>
         <select onchange="updateStatus(${r.id},this.value)" class="status-${r.status}">
           <option value="pending" ${r.status==='pending'?'selected':''}>pending</option>
           <option value="accepted" ${r.status==='accepted'?'selected':''}>accepted</option>
           <option value="completed" ${r.status==='completed'?'selected':''}>completed</option>
           <option value="cancelled" ${r.status==='cancelled'?'selected':''}>cancelled</option>
         </select>
       </td>
       <td><img src="${r.partner_photo}" width="50"></td>
       <td><button onclick="delRow(${r.id})">Delete</button></td>
     </tr>`;
   });
   document.getElementById('data').innerHTML = html;
 });
}

function updateStatus(id,status){
 fetch('?api=update',{
   method:'POST',
   headers:{'Content-Type':'application/x-www-form-urlencoded'},
   body:`id=${id}&status=${status}`
 }).then(()=>loadData());
}

function delRow(id){
 if(!confirm('Delete this request?')) return;
 fetch('?api=delete',{
   method:'POST',
   headers:{'Content-Type':'application/x-www-form-urlencoded'},
   body:`id=${id}`
 }).then(()=>loadData());
}

loadData();
</script>
</body>
</html>