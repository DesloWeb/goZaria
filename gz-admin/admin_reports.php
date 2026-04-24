<?php
  /******************************************************
   * goZaria – ADMIN REPORTS (Single File)
   * - Uses PDO from admin-contrl/db.php (expects $pdo)
   * - API endpoints handled via ?action=...
   * - Actions: list, get, create, update, delete, bulk_delete, export_csv
   * - Frontend: CRUD UI, modal form for add/edit, search, pagination
   ******************************************************/

    require_once 'admin-contrl/db.php';
    require_once 'admin-contrl/auth_check.php';

    if (session_status() !== PHP_SESSION_ACTIVE) {
      session_start();
    }

    /* ==========================
      CSRF + Honeypot (INLINE)
      ========================== */

    // Create CSRF token once per session
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    // Helper to validate CSRF
    function verify_csrf($token) {
        return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
    }

    // Simple honeypot check
    function verify_honeypot($value) {
        return empty($value); // must be empty
    }
    
  // Simple auth guard (adapt to your auth system)
  if (!isset($_SESSION['admin_username'])) {
      // If request is AJAX/API, return JSON; else redirect to login
      if (isset($_GET['action']) || (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && $_SERVER['HTTP_X_REQUESTED_WITH'] === 'XMLHttpRequest')) {
          http_response_code(401);
          echo json_encode(['success' => false, 'message' => 'Unauthorized']);
          exit;
      } else {
          header('Location: login.php');
          exit;
      }
  }

  // Helper: send JSON
  function json_response($data) {
      header('Content-Type: application/json; charset=utf-8');
      echo json_encode($data);
      exit;
  }

  // Simple input sanitizer for output
  function e($v) { return htmlspecialchars($v ?? '', ENT_QUOTES | ENT_HTML5, 'UTF-8'); }

  // === API HANDLERS ===
  if (isset($_GET['action'])) {
      $action = $_GET['action'];

      // Actions that MODIFY data
      $writeActions = ['create', 'update', 'delete', 'bulk_delete'];

      if (in_array($action, $writeActions, true)) {

          // Expect CSRF token from header
          $csrfHeader = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';

          // Honeypot value (sent via header)
          $honeypot = $_SERVER['HTTP_X_HONEYPOT'] ?? '';

          if (!verify_csrf($csrfHeader)) {
              json_response(['success' => false, 'message' => 'Invalid CSRF token']);
          }

          if (!verify_honeypot($honeypot)) {
              json_response(['success' => false, 'message' => 'Bot detected']);
          }
      }

      // LIST (with search + pagination)
      if ($action === 'list') {
          $page = max(1, (int)($_GET['page'] ?? 1));
          $perPage = max(10, min(100, (int)($_GET['per_page'] ?? 15)));
          $offset = ($page - 1) * $perPage;
          $search = trim($_GET['search'] ?? '');
          $where = '';
          $params = [];

          if ($search !== '') {
              $where = "WHERE full_name LIKE :q OR phone LIKE :q OR email LIKE :q OR issue_type LIKE :q OR message LIKE :q";
              $params[':q'] = '%' . $search . '%';
          }

          // Count total
          $countStmt = $pdo->prepare("SELECT COUNT(*) FROM reports $where");
          $countStmt->execute($params);
          $total = (int)$countStmt->fetchColumn();

          $stmt = $pdo->prepare("SELECT * FROM reports $where ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
          foreach ($params as $k => $v) $stmt->bindValue($k, $v);
          $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
          $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
          $stmt->execute();
          $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

          json_response([
              'success' => true,
              'data' => $rows,
              'meta' => [
                  'total' => $total,
                  'page' => $page,
                  'per_page' => $perPage,
                  'total_pages' => (int)ceil($total / $perPage)
              ]
          ]);
      }

      // GET single
      if ($action === 'get') {
          $id = (int)($_GET['id'] ?? 0);
          if (!$id) json_response(['success' => false, 'message' => 'Invalid id']);
          $stmt = $pdo->prepare("SELECT * FROM reports WHERE id = :id");
          $stmt->execute([':id' => $id]);
          $row = $stmt->fetch(PDO::FETCH_ASSOC);
          if (!$row) json_response(['success' => false, 'message' => 'Not found']);
          json_response(['success' => true, 'data' => $row]);
      }

      // CREATE
      if ($action === 'create') {
          $payload = json_decode(file_get_contents('php://input'), true);
          $full_name = trim($payload['full_name'] ?? '');
          $phone = trim($payload['phone'] ?? '');
          $email = trim($payload['email'] ?? '');
          $issue_type = trim($payload['issue_type'] ?? '');
          $message = trim($payload['message'] ?? '');

          if ($full_name === '' || $phone === '' || $issue_type === '' || $message === '') {
              json_response(['success' => false, 'message' => 'Please fill required fields']);
          }

          $stmt = $pdo->prepare("INSERT INTO reports (full_name, phone, email, issue_type, message) VALUES (:fn, :phone, :email, :it, :msg)");
          $ok = $stmt->execute([
              ':fn' => $full_name,
              ':phone' => $phone,
              ':email' => $email ?: null,
              ':it' => $issue_type,
              ':msg' => $message
          ]);
          if ($ok) {
              json_response(['success' => true, 'message' => 'Report created', 'id' => $pdo->lastInsertId()]);
          } else {
              json_response(['success' => false, 'message' => 'DB error']);
          }
      }

      // UPDATE
      if ($action === 'update') {
          $id = (int)($_GET['id'] ?? 0);
          $payload = json_decode(file_get_contents('php://input'), true);
          $full_name = trim($payload['full_name'] ?? '');
          $phone = trim($payload['phone'] ?? '');
          $email = trim($payload['email'] ?? '');
          $issue_type = trim($payload['issue_type'] ?? '');
          $message = trim($payload['message'] ?? '');

          if (!$id || $full_name === '' || $phone === '' || $issue_type === '' || $message === '') {
              json_response(['success' => false, 'message' => 'Invalid input']);
          }

          $stmt = $pdo->prepare("UPDATE reports SET full_name=:fn, phone=:phone, email=:email, issue_type=:it, message=:msg WHERE id=:id");
          $ok = $stmt->execute([
              ':fn' => $full_name,
              ':phone' => $phone,
              ':email' => $email ?: null,
              ':it' => $issue_type,
              ':msg' => $message,
              ':id' => $id
          ]);
          if ($ok) json_response(['success' => true, 'message' => 'Updated']);
          json_response(['success' => false, 'message' => 'DB error or no changes']);
      }

      // DELETE single
      if ($action === 'delete') {
          $id = (int)($_GET['id'] ?? 0);
          if (!$id) json_response(['success' => false, 'message' => 'Invalid id']);
          $stmt = $pdo->prepare("DELETE FROM reports WHERE id = :id");
          $ok = $stmt->execute([':id' => $id]);
          if ($ok) json_response(['success' => true, 'message' => 'Deleted']);
          json_response(['success' => false, 'message' => 'DB error']);
      }

      // BULK DELETE (expects JSON body with ids: [1,2,3])
      if ($action === 'bulk_delete') {
          $payload = json_decode(file_get_contents('php://input'), true);
          $ids = $payload['ids'] ?? [];
          if (!is_array($ids) || count($ids) === 0) json_response(['success' => false, 'message' => 'No ids provided']);
          // Build placeholder list
          $placeholders = implode(',', array_fill(0, count($ids), '?'));
          $stmt = $pdo->prepare("DELETE FROM reports WHERE id IN ($placeholders)");
          $ok = $stmt->execute($ids);
          if ($ok) json_response(['success' => true, 'message' => 'Deleted']);
          json_response(['success' => false, 'message' => 'DB error']);
      }

      // EXPORT CSV (honors search filter if provided)
      if ($action === 'export_csv') {
          $search = trim($_GET['search'] ?? '');
          $where = '';
          $params = [];
          if ($search !== '') {
              $where = "WHERE full_name LIKE :q OR phone LIKE :q OR email LIKE :q OR issue_type LIKE :q OR message LIKE :q";
              $params[':q'] = '%' . $search . '%';
          }
          $stmt = $pdo->prepare("SELECT * FROM reports $where ORDER BY created_at DESC");
          $stmt->execute($params);
          $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

          header('Content-Type: text/csv');
          header('Content-Disposition: attachment; filename="reports_export_' . date('Ymd_His') . '.csv"');
          $out = fopen('php://output', 'w');
          fputcsv($out, ['id','full_name','phone','email','issue_type','message','created_at']);
          foreach ($rows as $r) {
              fputcsv($out, [$r['id'],$r['full_name'],$r['phone'],$r['email'],$r['issue_type'],$r['message'],$r['created_at']]);
          }
          fclose($out);
          exit;
      }

      // Unknown action
      json_response(['success' => false, 'message' => 'Unknown action']);
  }

  // === HTML FRONTEND ===
  // If no action => render the admin UI
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin — Reports</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png">
  <link rel="manifest" href="/site.webmanifest">
</head>
<style>
    /* Minimal styles that align with your admin dashboard look.
       Replace/augment with your main CSS files. */
    :root{--bg:#0f1724;--card:#0b1220;--accent:#3b82f6;--muted:#9aa8bf;color-scheme:dark}
    body{font-family:Inter, system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial; margin:0; background:#071027; color:#e6eef8}
    /* .container{max-width:1200px;margin:28px auto;padding:18px} */
    .header{display:flex;align-items:center;justify-content:space-between;margin-bottom:18px}
    .brand{font-weight:700;font-size:18px}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));border-radius:12px;padding:16px;box-shadow:0 6px 18px rgba(2,6,23,0.6)}
    .toolbar{display:flex;gap:8px;align-items:center}
    .btn{background:var(--accent);border:none;color:white;padding:8px 12px;border-radius:8px;cursor:pointer}
    .btn.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06)}
    .table{width:100%;border-collapse:collapse;margin-top:12px}
    .table th, .table td{padding:10px 8px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.03)}
    .small{color:var(--muted)}
    .muted{color:var(--muted)}
    .search{padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}
    .actions{display:flex;gap:6px}
    .pill{display:inline-block;padding:6px 8px;border-radius:999px;background:rgba(255,255,255,0.03);font-size:12px}
    /* modal */
    .modal-backdrop{position:fixed;inset:0;background:rgba(0,0,0,0.6);display:none;align-items:center;justify-content:center;padding:20px}
    .modal{background:var(--card);border-radius:12px;padding:16px;max-width:720px;width:100%}
    .grid{display:grid;grid-template-columns:repeat(2,1fr);gap:8px}
    input, textarea, select{width:100%;padding:8px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit}
    .table-wrap{overflow:auto;max-height:60vh}
    .checkbox{width:16px;height:16px}
    .danger{background:#ef4444}
    .success{background:#10b981}
    .muted-text{color:var(--muted);font-size:13px}
    .pagination{display:flex;gap:6px;align-items:center;margin-top:12px}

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
<script>
  const CSRF_TOKEN = "<?= $_SESSION['csrf_token'] ?>";
</script>
<body>

<div class="page-container">

    <?php include_once 'sidebar.php'; ?>

    <div class="main-content">
<div class="container">
  <div class="header">
    <div>
      <div class="brand">goZaria Admin — Reports</div>
      <div class="small muted">Manage user reports & feedback</div>
    </div>
    <div class="toolbar">
      <input id="searchInput" class="search" placeholder="Search by name, phone, email, issue..." />
      <button id="exportBtn" class="btn ghost">Export CSV</button>
      <button id="bulkDeleteBtn" class="btn danger">Delete Selected</button>
      <button style="display: none;" id="newBtn" class="btn">New Report</button>
    </div>
  </div>

  <div class="card">
    <div class="table-wrap">
      <table class="table" id="reportsTable">
        <thead>
          <tr>
            <th><input id="selectAll" type="checkbox" class="checkbox" /></th>
            <th>ID</th>
            <th>Full name</th>
            <th>Phone</th>
            <th>Email</th>
            <th>Issue type</th>
            <th>Message</th>
            <th>Created at</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody id="reportsTBody">
          <!-- rows inserted by JS -->
        </tbody>
      </table>
    </div>

    <div style="display:flex;justify-content:space-between;align-items:center;margin-top:12px">
      <div class="muted-text" id="metaInfo"></div>
      <div class="pagination" id="pagination"></div>
    </div>
  </div>
</div>

<!-- Modal (Add/Edit) -->
<div id="modalBackdrop" class="modal-backdrop">
  <div class="modal card" role="dialog" aria-modal="true" id="modalCard">
    <h3 id="modalTitle">New Report</h3>
    <form id="reportForm">
      <!-- Honeypot (bots will fill this, humans won’t) -->
      <input type="text" name="company_website" tabindex="-1" autocomplete="off" style="display:none">

      <input type="hidden" id="reportId" value="" />
      <div class="grid">
        <div>
          <label class="small muted">Full name</label>
          <input id="full_name" name="full_name" required />
        </div>
        <div>
          <label class="small muted">Phone</label>
          <input id="phone" name="phone" required />
        </div>
        <div>
          <label class="small muted">Email</label>
          <input id="email" name="email" type="email" />
        </div>
        <div>
          <label class="small muted">Issue type</label>
          <select id="issue_type" name="issue_type" required>
            <option value="">-- choose --</option>
            <option>Order problem</option>
            <option>Reservation</option>
            <option>Payment</option>
            <option>Feedback</option>
            <option>website</option>
            <option>Other</option>
          </select>
        </div>
      </div>
      <div style="margin-top:8px">
        <label class="small muted">Message</label>
        <textarea id="message" name="message" rows="5" required></textarea>
      </div>

       <div style="text-align:right;margin-top:12px;">
         <button type="button" class="btn ghost" id="cancelBtn">Close</button>
         <button type="submit" class="btn success" id="saveBtn">Save</button>
      </div>
    </form>
  </div>
</div>

<script>

  /* ==========================
   Global Fetch Wrapper
   ========================== */
  const originalFetch = window.fetch;
  window.fetch = function (url, options = {}) {
      options.headers = options.headers || {};

      options.headers['X-CSRF-TOKEN'] = CSRF_TOKEN;
      options.headers['X-HONEYPOT'] = ''; // must stay empty

      return originalFetch(url, options);
  };

  // Basic front-end interactions using Fetch to the same page with ?action=...
  const perPage = 15;
  let page = 1;
  let totalPages = 1;
  let currentSearch = '';

  const tbody = document.getElementById('reportsTBody');
  const metaInfo = document.getElementById('metaInfo');
  const paginationEl = document.getElementById('pagination');
  const searchInput = document.getElementById('searchInput');
  const exportBtn = document.getElementById('exportBtn');
  const newBtn = document.getElementById('newBtn');
  const modalBackdrop = document.getElementById('modalBackdrop');
  const modalTitle = document.getElementById('modalTitle');
  const reportForm = document.getElementById('reportForm');
  const reportId = document.getElementById('reportId');
  const selectAll = document.getElementById('selectAll');
  const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');

  function showModal(mode='new') {
    modalBackdrop.style.display = 'flex';
    if (mode === 'new') {
      modalTitle.textContent = 'New Report';
      reportForm.reset();
      reportId.value = '';
    } else {
      modalTitle.textContent = 'Edit Report';
    }
  }
  function hideModal() { modalBackdrop.style.display = 'none'; }

  document.getElementById('cancelBtn').addEventListener('click', hideModal);
  newBtn.addEventListener('click', () => showModal('new'));
  

  // search debounce
  let searchTimer = null;
  searchInput.addEventListener('input', (e) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
      currentSearch = e.target.value.trim();
      page = 1;
      fetchList();
    }, 350);
  });

  // export
  exportBtn.addEventListener('click', () => {
    const q = encodeURIComponent(currentSearch || '');
    window.location = '?action=export_csv&search=' + q;
  });

  // select all checkbox
  selectAll.addEventListener('change', (e) => {
    document.querySelectorAll('.row-select').forEach(cb => cb.checked = e.target.checked);
  });

  // bulk delete
  bulkDeleteBtn.addEventListener('click', async () => {
    const checked = Array.from(document.querySelectorAll('.row-select:checked')).map(cb => cb.value);
    if (!checked.length) return alert('Select at least one record');
    if (!confirm('Delete ' + checked.length + ' reports?')) return;
    const res = await fetch('?action=bulk_delete', {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify({ids: checked})
    });
    const j = await res.json();
    if (j.success) {
      fetchList();
    } else alert(j.message || 'Error');
  });

  // fetch list
  async function fetchList() {
    const resp = await fetch(`?action=list&page=${page}&per_page=${perPage}&search=${encodeURIComponent(currentSearch)}`);
    const j = await resp.json();
    if (!j.success) { alert('Failed to load'); return; }
    tbody.innerHTML = '';
    j.data.forEach(r => {
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td><input class="row-select checkbox" type="checkbox" value="${r.id}" /></td>
        <td>${r.id}</td>
        <td>${escapeHtml(r.full_name)}</td>
        <td class="small">${escapeHtml(r.phone)}</td>
        <td class="small">${escapeHtml(r.email)}</td>
        <td><span class="pill">${escapeHtml(r.issue_type)}</span></td>
        <td style="max-width:260px"><div class="small muted">${escapeHtml(r.message).slice(0,200)}</div></td>
        <td class="small muted">${r.created_at}</td>
        <td class="actions">
          <button class="btn ghost viewBtn" data-id="${r.id}">View</button>
          <button style="display: none;" class="btn" data-id="${r.id}" onclick="edit(${r.id})">Edit</button>
          <button class="btn danger" data-id="${r.id}" onclick="del(${r.id})">Delete</button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    // meta & pagination
    metaInfo.textContent = `${j.meta.total} reports — page ${j.meta.page} / ${j.meta.total_pages}`;
    totalPages = j.meta.total_pages;
    renderPagination();
  }

  // pagination render
  function renderPagination() {
    paginationEl.innerHTML = '';
    if (totalPages <= 1) return;
    const createBtn = (label, p) => {
      const b = document.createElement('button');
      b.textContent = label;
      b.className = 'btn ghost';
      b.addEventListener('click', () => { page = p; fetchList(); });
      return b;
    };
    if (page > 1) paginationEl.appendChild(createBtn('Prev', page - 1));
    paginationEl.appendChild(createBtn('Page ' + page, page));
    if (page < totalPages) paginationEl.appendChild(createBtn('Next', page + 1));
  }

  // view single (shows modal read-only)
  document.addEventListener('click', async (ev) => {
    if (ev.target.matches('.viewBtn')) {
      const id = ev.target.getAttribute('data-id');
      const resp = await fetch(`?action=get&id=${id}`);
      const j = await resp.json();
      if (!j.success) return alert('Not found');
      showModal('view');
      // populate
      reportId.value = j.data.id;
      document.getElementById('full_name').value = j.data.full_name;
      document.getElementById('phone').value = j.data.phone;
      document.getElementById('email').value = j.data.email;
      document.getElementById('issue_type').value = j.data.issue_type;
      document.getElementById('message').value = j.data.message;
      // Make inputs readonly
      Array.from(reportForm.elements).forEach(el => el.disabled = true);
      document.getElementById('saveBtn').style.display = 'none';
      document.getElementById('cancelBtn').textContent = 'Close';
    }
  });

  // edit
  async function edit(id) {
    const resp = await fetch(`?action=get&id=${id}`);
    const j = await resp.json();
    if (!j.success) return alert('Not found');
    showModal('edit');
    reportId.value = j.data.id;
    document.getElementById('full_name').value = j.data.full_name;
    document.getElementById('phone').value = j.data.phone;
    document.getElementById('email').value = j.data.email;
    document.getElementById('issue_type').value = j.data.issue_type;
    document.getElementById('message').value = j.data.message;
    Array.from(reportForm.elements).forEach(el => el.disabled = false);
    document.getElementById('saveBtn').style.display = 'inline-block';
    document.getElementById('cancelBtn').textContent = 'Cancel';
  }

  // delete
  async function del(id) {
    if (!confirm('Delete report #' + id + '?')) return;
    const resp = await fetch(`?action=delete&id=${id}`, {method:'POST'});
    const j = await resp.json();
    if (j.success) fetchList();
    else alert(j.message || 'Error');
  }

  // save (create or update)
  reportForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const id = reportId.value;
    const payload = {
      full_name: document.getElementById('full_name').value.trim(),
      phone: document.getElementById('phone').value.trim(),
      email: document.getElementById('email').value.trim(),
      issue_type: document.getElementById('issue_type').value,
      message: document.getElementById('message').value.trim()
    };
    const action = id ? `?action=update&id=${id}` : '?action=create';
    const resp = await fetch(action, {
      method: 'POST',
      headers: {'Content-Type':'application/json'},
      body: JSON.stringify(payload)
    });
    const j = await resp.json();
    if (j.success) {
      hideModal();
      fetchList();
    } else {
      alert(j.message || 'Error');
    }
  });

  // when modal closes, restore buttons
  modalBackdrop.addEventListener('click', (ev) => {
    if (ev.target === modalBackdrop) {
      hideModal();
      // re-enable
      Array.from(reportForm.elements).forEach(el => el.disabled = false);
      document.getElementById('saveBtn').style.display = 'inline-block';
      document.getElementById('cancelBtn').textContent = 'Cancel';
    }
  });

  // escape HTML utility
  function escapeHtml(s){ if(!s) return ''; return s.replaceAll('&','&amp;').replaceAll('<','&lt;').replaceAll('>','&gt;').replaceAll('"','&quot;'); }

  // initial load
  fetchList();

  // --- MODAL OPEN/CLOSE LOGIC ---

function openModal(editMode = false) {
    modalBackdrop.style.display = "flex";
    if (editMode) {
        modalTitle.textContent = "Edit Report";
    } else {
        modalTitle.textContent = "New Report";
        reportForm.reset();
        reportId.value = "";
    }
}

function closeModal() {
    modalBackdrop.style.display = "none";
}

// close button
document.getElementById("cancelBtn").addEventListener("click", closeModal);

// close when clicking backdrop
modalBackdrop.addEventListener("click", function (e) {
    if (e.target === modalBackdrop) {
        closeModal();
    }
});

</script>

</body>
</html>
