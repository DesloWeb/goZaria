<?php
    /******************************************************
     * goZaria – RIDER PROFILE MANAGEMENT (Single File)
     * - PDO Database Connection
     * - API Handlers (CRUD)
     * - Admin Dashboard UI
     ******************************************************/

    session_start();
    require_once 'admin-contrl/db.php'; // your PDO connection
    require_once 'admin-contrl/auth_check.php';
    require_once 'dbf/image_compressor.php'; 
    /*=====================================
    =            API HANDLERS              =
    =====================================*/

    function uploadRiderPhoto($file, $oldPhoto = null) {

        if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) {
            return $oldPhoto;
        }

        $allowed = ['jpg','jpeg','png','webp'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            return $oldPhoto;
        }

        $uploadDir = '../assets/images/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $filename = uniqid('rider_') . '.' . $ext;
        $path     = $uploadDir . $filename;
        $tmpPath  = $file['tmp_name'];

        // ✅ COMPRESS IMAGE HERE
        if (!optimize_image($tmpPath, $path)) {
            return $oldPhoto;
        }

        // ✅ DELETE OLD PHOTO
        if ($oldPhoto && file_exists($oldPhoto)) {
            unlink($oldPhoto);
        }

        return $path;
    }


    if (isset($_POST['action'])) {
        header('Content-Type: application/json');

        /* CREATE */
            if ($_POST['action'] === 'create') {

            $photoPath = uploadRiderPhoto($_FILES['rider_photo']);

            $stmt = $pdo->prepare("
                INSERT INTO rider_profile 
                (rider_name, rider_phone, rider_email, rider_age, rider_location, rider_vehicle, rider_description, rider_photo)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?)
            ");
            $stmt->execute([
                $_POST['rider_name'],
                $_POST['rider_phone'],
                $_POST['rider_email'],
                $_POST['rider_age'],
                $_POST['rider_location'],
                $_POST['rider_vehicle'],
                $_POST['rider_description'],
                $photoPath
            ]);

            echo json_encode(['success'=>true]);
            exit;
        }


        /* FETCH SINGLE */
        if ($_POST['action'] === 'fetch') {
            $stmt = $pdo->prepare("SELECT * FROM rider_profile WHERE rider_phone = ?");
            $stmt->execute([$_POST['rider_phone']]);
            echo json_encode($stmt->fetch());
            exit;
        }


        /* UPDATE */
        if ($_POST['action'] === 'update') {

            $old = $pdo->prepare("SELECT rider_photo FROM rider_profile WHERE rider_phone=?");
            $old->execute([$_POST['rider_phone']]);
            $oldPhoto = $old->fetchColumn();

            $photoPath = uploadRiderPhoto($_FILES['rider_photo'], $oldPhoto);

            $stmt = $pdo->prepare("
                UPDATE rider_profile SET
                    rider_name = ?,
                    rider_email = ?,
                    rider_age = ?,
                    rider_location = ?,
                    rider_vehicle = ?,
                    rider_description = ?,
                    rider_photo = ?
                WHERE rider_phone = ?
            ");

            $stmt->execute([
                $_POST['rider_name'],
                $_POST['rider_email'],
                $_POST['rider_age'],
                $_POST['rider_location'],
                $_POST['rider_vehicle'],
                $_POST['rider_description'],
                $photoPath,
                $_POST['rider_phone']
            ]);

            echo json_encode(['success' => true]);
            exit;
        }


        /* DELETE */
        if ($_POST['action'] === 'delete') {

            $old = $pdo->prepare("SELECT rider_photo FROM rider_profile WHERE rider_phone=?");
            $old->execute([$_POST['rider_phone']]);
            $photo = $old->fetchColumn();

            if ($photo && file_exists($photo)) {
                unlink($photo);
            }

            $stmt = $pdo->prepare("DELETE FROM rider_profile WHERE rider_phone=?");
            $stmt->execute([$_POST['rider_phone']]);

            echo json_encode(['success' => true]);
            exit;
        }

    }

    /* FETCH ALL */
    $riders = $pdo->query("SELECT * FROM rider_profile ORDER BY created_at DESC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Rider Profiles | goZaria Admin</title>
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    body { margin:0;font-family:Arial;background:#0f172a;color:#e5e7eb; }
    .wrapper { display:flex; }
    .content { flex:1;padding:20px; }

    table { width:100%;border-collapse:collapse;background:#020617; }
    th, td { padding:12px;border-bottom:1px solid #1e293b; }
    th { background:#020617;color:#93c5fd;text-align:left; }

    .btn { padding:6px 12px;border:none;border-radius:4px;cursor:pointer; }
    .btn-add { background:#22c55e;color:#022c22; }
    .btn-edit { background:#3b82f6;color:#fff; }
    .btn-del { background:#ef4444;color:#fff; }

    .modal {
        display:none;position:fixed;top:0;left:0;
        width:100%;height:100%;background:rgba(0,0,0,.7);
    }
    .modal-box {
        background:#020617;width:420px;margin:5% auto;padding:20px;border-radius:8px;
    }
    input, textarea {
        width:100%;padding:8px;margin-bottom:10px;
        background:#020617;border:1px solid #1e293b;color:#fff;
    }
    .close { float:right;cursor:pointer;color:#f87171;font-size:20px; }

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

<h2>Rider Profiles</h2>
<button class="btn btn-add" onclick="openModal()">+ Add Rider</button>
<br> <br>
<table>
<thead>
<tr>
    <th>Name</th>
    <th>Phone</th>
    <th>Location</th>
    <th>Age</th>
    <th>Photo</th>
    <th>Actions</th>
</tr>
</thead>
<tbody>
<?php foreach ($riders as $r): ?>
<tr>
    <td><?=htmlspecialchars($r['rider_name'])?></td>
    <td><?=htmlspecialchars($r['rider_phone'])?></td>
    <td><?=htmlspecialchars($r['rider_location'])?></td>
    <td><?=htmlspecialchars($r['rider_age'])?></td>
    <td><img src="<?=htmlspecialchars($r['rider_photo'])?>" width="40"></td>
    <td>
        <button class="btn btn-edit" onclick="editRider('<?=$r['rider_phone']?>')">Edit</button>
        <button class="btn btn-del" onclick="deleteRider('<?=$r['rider_phone']?>')">Delete</button>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

</div>
</div>

<!-- MODAL -->
<div class="modal" id="riderModal">
<div class="modal-box">
<span class="close" onclick="closeModal()">×</span>
<h3 id="modalTitle">Add Rider</h3>

<input type="hidden" id="action">
<input type="hidden" id="rider_phone_old">

<input id="rider_name" placeholder="Rider Name">
<input id="rider_phone" placeholder="Phone">
<input id="rider_email" placeholder="Email">
<input id="rider_age" placeholder="Age">
<input id="rider_location" placeholder="Location">
<input id="rider_vehicle" placeholder="vehicle">
<textarea id="rider_description" placeholder="Description"></textarea>
<input type="file" id="rider_photo" accept="image/*">

<button class="btn btn-add" onclick="saveRider()">Save</button>
</div>
</div>

<script>
    function openModal() {
        document.getElementById('action').value = 'create';
        document.getElementById('riderModal').style.display='block';
    }

    function closeModal() {
        document.getElementById('riderModal').style.display='none';
    }

    function editRider(phone) {
        fetch('', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'action=fetch&rider_phone='+encodeURIComponent(phone)
        })
        .then(r => r.json())
        .then(d => {

            document.getElementById('modalTitle').innerText = 'Edit Rider';
            document.getElementById('action').value = 'update';

            rider_name.value = d.rider_name;
            rider_phone.value = d.rider_phone;
            rider_phone.disabled = true;

            rider_email.value = d.rider_email;
            rider_age.value = d.rider_age;
            rider_location.value = d.rider_location;
            rider_vehicle.value = d.rider_vehicle;
            rider_description.value = d.rider_description;

            // ❌ DO NOT TOUCH FILE INPUT
            // rider_photo.value = '';

            document.getElementById('riderModal').style.display = 'block';
        });
    }

    function saveRider() {

        let form = new FormData();

        form.append('action', document.getElementById('action').value);
        form.append('rider_name', rider_name.value);
        form.append('rider_phone', rider_phone.value);
        form.append('rider_email', rider_email.value);
        form.append('rider_age', rider_age.value);
        form.append('rider_location', rider_location.value);
        form.append('rider_vehicle', rider_vehicle.value);
        form.append('rider_description', rider_description.value);

        if (rider_photo.files.length > 0) {
            form.append('rider_photo', rider_photo.files[0]);
        }

        fetch('', {
            method: 'POST',
            body: form
        })
        .then(r => r.json())
        .then(res => {
            if (res.success) {
                location.reload();
            } else {
                alert('Update failed');
            }
        });
    }



    function deleteRider(phone) {
        if (!confirm('Delete this rider?')) return;
        fetch('', {
            method:'POST',
            headers:{'Content-Type':'application/x-www-form-urlencoded'},
            body:'action=delete&rider_phone='+phone
        }).then(()=>location.reload());
    }
</script>

</body>
</html>
