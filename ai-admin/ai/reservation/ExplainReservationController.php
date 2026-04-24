<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// /admin/ai/reservation/ExplainReservationController.php

// session_start();
require_once '../../db.php';
require_once '../../auth_check.php';
require_once 'ReservationAIService.php';

header('Content-Type: application/json');

// 1. Validate input
if (!isset($_POST['reservation_id']) || !is_numeric($_POST['reservation_id'])) {
    http_response_code(400);
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid reservation ID'
    ]);
    exit;
}

$reservationId = (int) $_POST['reservation_id'];

try {
    // 2. Run AI explanation pipeline
    $service = new ReservationAIService();
    $result = $service->explain($reservationId);

    // 3. Return response
    echo json_encode([
        'status' => 'success',
        'data' => $result
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
