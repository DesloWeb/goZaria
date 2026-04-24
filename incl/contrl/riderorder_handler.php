<?php
header("Content-Type: application/json");

  require_once 'conn.php';
  require_once 'middleware/csrf.php';
  require_once 'middleware/rate_limit.php';
  require_once 'middleware/input_hardcheck.php';
  
  $csrf_token = generate_csrf_token();

$response = ["status" => "error", "message" => "Unknown error"];

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Invalid request method.");
    }

    /* ===============================
       GET & SANITIZE INPUTS
    =============================== */

    $requester_name    = sanitize_string($_POST['sender_name'] ?? "");
    $requester_phone   = sanitize_phone($_POST['sender_phone'] ?? "");
    $requester_address = sanitize_textarea($_POST['sender_address'] ?? "");

    $rider_name        = sanitize_string($_POST['partner_name'] ?? "");
    $rider_phone       = sanitize_phone($_POST['partner_phone'] ?? "");
    $rider_location    = sanitize_textarea($_POST['partner_location'] ?? "");
    $rider_vehicle    = sanitize_string($_POST['partner_vehicle'] ?? "");
    $rider_description = sanitize_textarea($_POST['partner_description'] ?? "");
    $rider_photo       = trim($_POST['partner_photo'] ?? "");

    //---CSRF PROTECTION
    if (!validate_csrf_token($_POST['csrf_token'] ?? null)) {
        http_response_code(403);
        exit('Invalid CSRF token');
    }

    //---Honeypot check
    if (!empty($_POST['website'])) {
        http_response_code(403);
        exit('Bot detected');
    }

    //--- RATE LIMITING GUARD
    $ip = $_SERVER['REMOTE_ADDR'];
    if (!check_rate_limit($pdo, $requester_phone, $ip)) {
        http_response_code(429);
        exit('Too many requests. Please try again later.');
    }

    /* ===============================
       BACKEND VALIDATION
    =============================== */

    if (
        !$requester_name ||
        !$requester_phone ||
        !$requester_address ||
        !$rider_name ||
        !$rider_phone ||
        !$rider_location ||
        !$rider_vehicle
    ) {
        throw new Exception("Please fill all required fields.");
    }

    if (strlen($requester_name) < 3) {
        throw new Exception("Full name must be at least 3 characters.");
    }

    if (!preg_match("/^[0-9\+\-\s]{7,20}$/", $requester_phone)) {
        throw new Exception("Invalid phone number.");
    }

    if (strlen($requester_address) > 255) {
        throw new Exception("Address is too long.");
    }

    if (strlen($rider_location) > 150) {
        throw new Exception("Rider location is too long.");
    }

    if (strlen($rider_photo) > 255) {
        throw new Exception("Invalid rider photo URL.");
    }

    /* ===============================
       SAVE / UPDATE USER
    =============================== */

    $stmt = $pdo->prepare("SELECT id FROM users WHERE phone_number = ?");
    $stmt->execute([$requester_phone]);

    if ($stmt->rowCount() === 0) {

        $insertUser = $pdo->prepare("
            INSERT INTO users (full_name, phone_number, location)
            VALUES (?, ?, ?)
        ");
        $insertUser->execute([
            $requester_name,
            $requester_phone,
            $requester_address
        ]);

    } else {

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        $updateUser = $pdo->prepare("
            UPDATE users
            SET full_name = ?, location = ?
            WHERE id = ?
        ");
        $updateUser->execute([
            $requester_name,
            $requester_address,
            $user['id']
        ]);
    }

    /* ===============================
       INSERT RIDE ORDER
    =============================== */

    $insertOrder = $pdo->prepare("
        INSERT INTO ride_order (
            requester_name,
            requester_phone,
            requester_address,
            rider_name,
            rider_phone,
            rider_location,
            rider_vehicle,
            rider_description,
            rider_photo
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $insertOrder->execute([
        $requester_name,
        $requester_phone,
        $requester_address,
        $rider_name,
        $rider_phone,
        $rider_location,
        $rider_vehicle,
        $rider_description,
        $rider_photo
    ]);

    /* ===============================
       SUCCESS RESPONSE
    =============================== */

    $response = [
        "status" => "success",
        "message" => "Ride order submitted successfully.",
        "details" => [
            "sender"  => $requester_name,
            "phone"   => $requester_phone,
            "summary" => "Ride request for {$rider_name} submitted on " .
                         date("F j, Y, g:i a")
        ]
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
