<!-- DELETE ENDPOINTS UPDATED -->
### Unified Delete Endpoint (AJAX + CSRF + JSON)
```php
<?php
require_once '../incl/contrl/conn.php';
require_once 'csrf.php';
session_start();
header('Content-Type: application/json');


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
echo json_encode(['status'=>'error','message'=>'Invalid request method']);
exit;
}


if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
echo json_encode(['status'=>'error','message'=>'Invalid CSRF token']);
exit;
}


$type = $_POST['type'] ?? '';
$id = (int)($_POST['id'] ?? 0);


$allowed = [
'items' => 'items',
'orders' => 'orders',
'reservations' => 'reservations',
'users' => 'users',
'send_me' => 'send_me',
'rider_profile' => 'rider_profile',
'ride_order' => 'ride_order',
'partner_profile' => 'partner_profile'
];


if (!isset($allowed[$type])) {
echo json_encode(['status'=>'error','message'=>'Invalid delete type']);
exit;
}


table = $allowed[$type];
$primary = 'id'; // Ensure tables have primary key


$stmt = $pdo->prepare("DELETE FROM $table WHERE $primary = :id");
$stmt->execute(['id' => $id]);


if ($stmt->rowCount()) {
echo json_encode(['status'=>'success','deleted_id'=>$id]);
} else {
echo json_encode(['status'=>'error','message'=>'Delete failed']);
}
exit;
?>
```


### AJAX Delete Handler
```javascript
function deleteRecord(type, id) {
Swal.fire({
title: "Confirm Delete",
text: "This action cannot be undone",
icon: "warning",
showCancelButton: true,
confirmButtonText: "Delete",
}).then((result) => {
if (!result.isConfi