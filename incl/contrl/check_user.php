<?php
require_once 'conn.php'; // include your PDO connection file
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $phone = trim($_POST['phone'] ?? '');

    if (empty($phone)) {
        echo json_encode(['status' => 'error', 'message' => 'No phone number provided']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE phone_number = :phone LIMIT 1");
        $stmt->execute([':phone' => $phone]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            echo json_encode([
                'status' => 'found',
                'data' => [
                    'id' => $user['id'],
                    'full_name' => $user['full_name'] ?? '',
                    'location' => $user['location'] ?? ''
                    // 'note' => $user['note'] ?? ''
                ]
            ]);
        } else {
            echo json_encode(['status' => 'not_found']);
        }
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
}
