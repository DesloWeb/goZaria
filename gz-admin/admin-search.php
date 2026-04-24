<?php
    session_start();

    // ================= CSRF =================
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Block invalid AJAX requests
    if (isset($_GET['api'])) {
        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        if (!hash_equals($_SESSION['csrf_token'], $csrf)) {
            http_response_code(403);
            echo json_encode(['error' => 'Invalid CSRF token']);
            exit;
        }
    }

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/auth_check.php';

    /* ================= AJAX SEARCH API ================= */
    if (isset($_GET['api']) && $_GET['api'] === 'search') {
        $table = $_GET['table'] ?? '';
        $query = trim($_GET['query'] ?? '');

        $allowedTables = [
            'orders',
            'reservations',
            'ride_order',
            'send_me',
            'users',
            'contact_us',
            'reports'
        ];

        if (!in_array($table, $allowedTables) || $query === '') {
            echo json_encode([]);
            exit;
        }

        // Build dynamic WHERE conditions
        $conditions = ["id = :exact"];
        $params = ['exact' => $query];

        $like = "%$query%";

        $columns = [
            'orders' => ['full_name', 'phone', 'created_at'],
            'reservations' => ['full_name', 'phone', 'created_at'],
            'ride_order' => ['requester_name', 'requester_phone', 'created_at'],
            'send_me' => ['sender_name', 'sender_phone', 'created_at'],
            'users' => ['full_name', 'phone_number', 'created_at'],
            'contact_us' => ['full_name', 'phone', 'created_at'],
            'reports' => ['full_name', 'phone', 'created_at']
        ];

        foreach ($columns[$table] as $i => $col) {
            $conditions[] = "$col LIKE :like$i";
            $params["like$i"] = $like;
        }

        // Date search
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $query)) {
            $conditions[] = "DATE(created_at) = :date";
            $params['date'] = $query;
        }

        $sql = "SELECT * FROM `$table`
                WHERE " . implode(' OR ', $conditions) . "
                ORDER BY created_at DESC
                LIMIT 20";

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
        exit;
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Live Search — goZaria</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<style>
    :root{
        --bg:#f8fafc;--card:#fff;--text:#0f172a;
        --border:#e2e8f0;--primary:#2563eb;--muted:#64748b;
    }
    [data-theme="dark"]{
        --bg:#020617;--card:#0f172a;--text:#e5e7eb;
        --border:#1e293b;--primary:#3b82f6;--muted:#94a3b8;
    }
    *{box-sizing:border-box;font-family:system-ui}
    body{margin:0;background:var(--bg);color:var(--text)}
    .container{max-width:1200px;margin:auto;padding:20px}
    .card{background:var(--card);border:1px solid var(--border);
        border-radius:14px;padding:20px;margin-top:20px}
    .header{display:flex;justify-content:space-between;align-items:center}
    .toggle{cursor:pointer;padding:8px 14px;border-radius:8px;
            border:1px solid var(--border)}
    .controls{display:grid;grid-template-columns:1fr 2fr;
            gap:12px;margin-top:10px}
    input,select{padding:12px;border-radius:8px;
                border:1px solid var(--border);
                background:var(--bg);color:var(--text)}
    table{width:100%;border-collapse:collapse;margin-top:15px}
    th,td{padding:12px;border-bottom:1px solid var(--border);text-align:left}
    th{font-size:13px;color:var(--muted)}
    .actions a{
        margin-right:8px;
        text-decoration:none;
        font-size:13px;
        color:var(--primary);
    }
    @media(max-width:768px){
        .controls{grid-template-columns:1fr}
        table{font-size:14px}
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
<body>
<div class="page-container">

    <?php include_once 'sidebar.php'; ?>

    <div class="main-content">
        
    <div class="header">
        <h2>⚡ Live Admin Search</h2>
        <div class="toggle" onclick="toggleTheme()">🌓 Theme</div>
    </div>

    <div class="card">
        <div class="controls">
            <select id="table">
                <option value="">Select Table</option>
                <option value="orders">Orders</option>
                <option value="reservations">Reservations</option>
                <option value="ride_order">Ride Orders</option>
                <option value="send_me">Send Me</option>
                <option value="users">Users</option>
                <option value="contact_us">Contact Us</option>
                <option value="reports">Reports</option>
            </select>
            <input type="text" id="query" placeholder="Search by ID, name, phone or date (YYYY-MM-DD)">
        </div>

        <table id="results" style="display:none">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Details</th>
                    <th>Created</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div id="previewBox" style="display:none;margin-top:20px;
     border:1px solid var(--border);border-radius:12px;
     padding:16px;background:var(--card)">
     
        <div style="display:flex;justify-content:space-between;align-items:center">
            <h3 style="margin:0">🔍 Record Preview</h3>
            <button onclick="closePreview()" style="cursor:pointer">✖</button>
        </div>

        <div id="previewContent" style="margin-top:12px"></div>
    </div>

</div>

<script>
const CSRF_TOKEN = "<?= $_SESSION['csrf_token'] ?>";

const photoColumns = {
    users: 'photo',
    ride_order: 'rider_photo',
    orders: 'item_photo',
    reservations: 'item_photo',
    reports: 'photo'
};

const root=document.documentElement;
root.setAttribute('data-theme',localStorage.getItem('theme')||'light');

function toggleTheme(){
    const t=root.getAttribute('data-theme')==='dark'?'light':'dark';
    root.setAttribute('data-theme',t);
    localStorage.setItem('theme',t);
}

let timer;
document.getElementById('query').addEventListener('input',()=>{
    clearTimeout(timer);
    timer=setTimeout(liveSearch,300);
});
document.getElementById('table').addEventListener('change',liveSearch);

function liveSearch(){
    const table=document.getElementById('table').value;
    const query=document.getElementById('query').value.trim();
    const tbody=document.querySelector('#results tbody');
    const tableEl=document.getElementById('results');

    if(!table||query.length<1){
        tableEl.style.display='none';
        tbody.innerHTML='';
        return;
    }

    fetch(`admin-search.php?api=search&table=${table}&query=${encodeURIComponent(query)}`,{
        headers:{ 'X-CSRF-TOKEN': CSRF_TOKEN }
    })
    .then(r=>r.json())
    .then(data=>{
        tbody.innerHTML='';
        if(!data.length){
            tableEl.style.display='none';
            return;
        }
        tableEl.style.display='table';

        data.forEach(row=>{
            tbody.innerHTML+=`
            <tr>
                <td>${row.id}</td>
                <td>${Object.values(row)[1] ?? ''}</td>
                <td>${row.created_at ?? ''}</td>
                <td class="actions">
                    <a href="#" onclick='preview(${JSON.stringify(row)}, "${table}")'>View</a>
                    <a href="${table}.php?edit=${row.id}">Edit</a>
                </td>
            </tr>`;
        });
    });
}

function preview(row, table){
    const box=document.getElementById('previewBox');
    const content=document.getElementById('previewContent');
    content.innerHTML='';

    // Image preview
    const imgCol = photoColumns[table];
    if (imgCol && row[imgCol]) {
        content.innerHTML += `
        <img src="${row[imgCol]}" 
             style="max-width:120px;border-radius:10px;margin-bottom:10px"><br>`;
    }

    // Text details
    Object.entries(row).forEach(([k,v])=>{
        if (k !== imgCol) {
            content.innerHTML += `<div><strong>${k}:</strong> ${v ?? ''}</div>`;
        }
    });

    box.style.display='block';
    box.scrollIntoView({behavior:'smooth'});
}

function closePreview(){
    document.getElementById('previewBox').style.display='none';
}
</script>

</body>
</html>
