<?php
    session_start();
    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/auth_check.php';

    $uploadDir = '../assets/images/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    /* ================= API ================= */
    if (isset($_POST['action'])) {
        header('Content-Type: application/json');

        /* CREATE */
        if ($_POST['action'] === 'create') {
            $photo = time().'_'.$_FILES['partner_photo']['name'];
            move_uploaded_file($_FILES['partner_photo']['tmp_name'], $uploadDir.$photo);

            $stmt = $pdo->prepare("
                INSERT INTO partner_profile
                (partner_name, partner_phone, partner_email, partner_age, partner_location, partner_description, partner_photo)
                VALUES (?,?,?,?,?,?,?)
            ");
            $stmt->execute([
                $_POST['partner_name'],
                $_POST['partner_phone'],
                $_POST['partner_email'],
                $_POST['partner_age'],
                $_POST['partner_location'],
                $_POST['partner_description'],
                $photo
            ]);
            echo json_encode(['status'=>'created']); exit;
        }

        /* FETCH */
        if ($_POST['action'] === 'fetch') {
            $stmt = $pdo->query("SELECT * FROM partner_profile ORDER BY created_at DESC");
            echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC)); exit;
        }

        /* UPDATE */
        if ($_POST['action'] === 'update') {
            $sqlPhoto = '';
            $params = [
                $_POST['partner_name'],
                $_POST['partner_email'],
                $_POST['partner_age'],
                $_POST['partner_location'],
                $_POST['partner_description'],
            ];

           if (!empty($_FILES['partner_photo']['name'])) {

                // Fetch old photo
                $old = $pdo->prepare("SELECT partner_photo FROM partner_profile WHERE partner_phone=?");
                $old->execute([$_POST['partner_phone']]);
                $oldPhoto = $old->fetchColumn();

                if ($oldPhoto && file_exists($uploadDir.$oldPhoto)) {
                    unlink($uploadDir.$oldPhoto);
                }

                $photo = time().'_'.$_FILES['partner_photo']['name'];
                move_uploaded_file($_FILES['partner_photo']['tmp_name'], $uploadDir.$photo);

                $sqlPhoto = ", partner_photo=?";
                $params[] = $photo;
            }
            $params[] = $_POST['partner_phone'];

            $stmt = $pdo->prepare("
                UPDATE partner_profile SET
                    partner_name=?,
                    partner_email=?,
                    partner_age=?,
                    partner_location=?,
                    partner_description=?
                    $sqlPhoto
                WHERE partner_phone=?
            ");
            $stmt->execute($params);
            echo json_encode(['status'=>'updated']); exit;
        }

        /* DELETE */
        if ($_POST['action'] === 'delete') {
            $stmt = $pdo->prepare("SELECT partner_photo FROM partner_profile WHERE partner_phone=?");
            $stmt->execute([$_POST['partner_phone']]);
            $photo = $stmt->fetchColumn();

            if ($photo && file_exists($uploadDir.$photo)) {
                unlink($uploadDir.$photo);
            }

            $stmt = $pdo->prepare("DELETE FROM partner_profile WHERE partner_phone=?");
            $stmt->execute([$_POST['partner_phone']]);

            echo json_encode(['status'=>'deleted']); exit;
        }

    }
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Partner Management | goZaria</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body {
        margin:0;
        font-family: Arial, sans-serif;
        background:#0f172a;
        color:#fff;
    }

    .container {
        padding:25px;
    }

    .header {
        display:flex;
        justify-content:space-between;
        align-items:center;
        margin-bottom:20px;
    }

    .btn {
        padding:10px 16px;
        border:none;
        border-radius:6px;
        cursor:pointer;
        font-size:14px;
    }

    .btn-add { background:#2563eb; color:#fff }
    .btn-edit { background:#16a34a; color:#fff }
    .btn-del { background:#dc2626; color:#fff }

    .card {
        background:#020617;
        border-radius:8px;
        padding:20px;
    }

    /* SLIDE FORM */
    #partnerFormWrapper {
        max-height:0;
        overflow:hidden;
        transition:max-height .4s ease;
        margin-bottom:20px;
    }

    #partnerFormWrapper.open {
        max-height:900px;
    }

    input, textarea {
        width:100%;
        padding:10px;
        margin-bottom:12px;
        background:#020617;
        border:1px solid #334155;
        color:#fff;
        border-radius:5px;
    }

    table {
        width:100%;
        border-collapse:collapse;
    }

    th, td {
        padding:12px;
        border-bottom:1px solid #334155;
    }

    th {
        text-align:left;
        color:#cbd5f5;
    }

    img {
        width:45px;
        height:45px;
        object-fit:cover;
        border-radius:6px;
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
<div class="header">
    <h2>Partner Profiles</h2>
    <button class="btn btn-add" onclick="openForm()">+ Add Partner</button>
</div>

<div id="partnerFormWrapper" class="card">
<div class="header">
    <h3 id="formTitle">Add Partner</h3>
    <button class="btn btn-del" onclick="closeForm()">✕</button>
</div>

<form id="partnerForm" enctype="multipart/form-data">
<input type="hidden" name="action" value="create">

<input type="text" name="partner_name" placeholder="Partner Name" required>
<input type="text" name="partner_phone" placeholder="Phone" required>
<input type="email" name="partner_email" placeholder="Email" required>
<input type="text" name="partner_age" placeholder="Age" required>
<input type="text" name="partner_location" placeholder="Location" required>
<textarea name="partner_description" placeholder="Description"></textarea>
<input type="file" name="partner_photo">

<button class="btn btn-add" id="formBtn">Save Partner</button>
</form>
</div>


<div class="card">
<table>
<thead>
<tr>
<th>Photo</th>
<th>Name</th>
<th>Phone</th>
<th>Email</th>
<th>Location</th>
<th>Actions</th>
</tr>
</thead>
<tbody id="partnerData"></tbody>
</table>
</div>
</div>

<script>
let editMode = false;


function openForm(data = null) {
    const wrapper = document.getElementById('partnerFormWrapper');
    const form = document.getElementById('partnerForm');

    wrapper.classList.add('open');

    if (data) {
        document.getElementById('formTitle').innerText = 'Edit Partner';
        document.getElementById('formBtn').innerText = 'Update Partner';

        form.querySelector('[name="action"]').value = 'update';

        form.partner_name.value = data.partner_name;
        form.partner_phone.value = data.partner_phone;
        form.partner_phone.readOnly = true;

        form.partner_email.value = data.partner_email;
        form.partner_age.value = data.partner_age;
        form.partner_location.value = data.partner_location;
        form.partner_description.value = data.partner_description;

        // ❌ NEVER set file input value
        // form.partner_photo.value = '';

    } else {
        document.getElementById('formTitle').innerText = 'Add Partner';
        document.getElementById('formBtn').innerText = 'Save Partner';

        form.querySelector('[name="action"]').value = 'create';
        form.reset();
        form.partner_phone.readOnly = false;
    }
}


function closeForm(){
    document.getElementById('partnerFormWrapper').classList.remove('open');
}

function loadPartners(){
    fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=fetch'})
    .then(res=>res.json())
    .then(data=>{
        let html='';
        data.forEach(p=>{
            html+=`
            <tr>
                <td><img src="../assets/images/${p.partner_photo}"></td>
                <td>${p.partner_name}</td>
                <td>${p.partner_phone}</td>
                <td>${p.partner_email}</td>
                <td>${p.partner_location}</td>
                <td>
                    <button class="btn btn-edit" onclick='openForm(${JSON.stringify(p)})'>Edit</button>
                    <button class="btn btn-del" onclick="deletePartner('${p.partner_phone}')">Delete</button>
                </td>
            </tr>`;
        });
        document.getElementById('partnerData').innerHTML=html;
    });
}

document.getElementById('partnerForm').onsubmit = function (e) {
    e.preventDefault();

    fetch('', {
        method: 'POST',
        body: new FormData(this)
    })
    .then(res => res.json())
    .then(() => {
        location.reload(); // 🔄 reload after CRUD
    });
};


function deletePartner(phone){
    if(!confirm('Delete this partner?')) return;
    fetch('',{method:'POST',headers:{'Content-Type':'application/x-www-form-urlencoded'},body:'action=delete&partner_phone='+phone})
    .then(()=>loadPartners());
}

loadPartners();

</script>

</body>
</html>
