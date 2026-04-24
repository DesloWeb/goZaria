<?php
// require_once __DIR__ . '/ai/ai_analyzer.php';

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

    

    // ---- GET & SANITIZE INPUTS ----
    $sender_name        = sanitize_string($_POST['sender_name'] ?? "");
    $sender_phone       = sanitize_phone($_POST['sender_phone'] ?? "");
    $sender_address     = sanitize_textarea($_POST['sender_address'] ?? "");
    $errand             = sanitize_textarea($_POST['errand'] ?? "");
    $partner_name       = sanitize_string($_POST['partner_name'] ?? "");
    $partner_phone      = sanitize_phone($_POST['partner_phone'] ?? "");
    $partner_location   = sanitize_textarea($_POST['partner_location'] ?? "");
    $partner_description = sanitize_textarea($_POST['partner_description'] ?? "");
    $partner_photo      = trim($_POST['partner_photo'] ?? "");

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
    if (!check_rate_limit($pdo, $sender_phone, $ip)) {
        http_response_code(429);
        exit('Too many requests. Please try again later.');
    }

    // -------------------------------------
    // 🔒 BACKEND VALIDATION SECTION
    // -------------------------------------

    // Empty field checks
    if (!$sender_name || !$sender_phone || !$sender_address || !$errand || !$partner_name) {
        throw new Exception("Please fill all required fields.");
    }

    // Length validation
    if (strlen($sender_name) < 3) throw new Exception("Sender name is too short.");
    if (strlen($errand) < 10) throw new Exception("Errand message is too short (minimum 10 characters).");

    // Phone validation (Nigerian pattern accepted too)
    if (!preg_match("/^[0-9\+\-\s]{7,20}$/", $sender_phone)) {
        throw new Exception("Invalid sender phone number.");
    }

    if ($partner_phone && !preg_match("/^[0-9\+\-\s]{7,20}$/", $partner_phone)) {
        throw new Exception("Invalid partner phone number.");
    }

    // Maximum lengths
    if (strlen($sender_address) > 255) throw new Exception("Sender address is too long.");
    if (strlen($partner_location) > 150) throw new Exception("Partner location is too long.");
    if (strlen($partner_photo) > 255) throw new Exception("Partner photo URL is too long.");

    // Description limit
    if (strlen($partner_description) > 1000) {
        throw new Exception("Partner description is too long (max 1000 characters).");
    }

    // -------------------------------------
    // ✔ SAVE USER IN USERS TABLE
    // -------------------------------------

    $stmt = $pdo->prepare("SELECT id FROM users WHERE phone_number = ?");
    $stmt->execute([$sender_phone]);

    if ($stmt->rowCount() === 0) {

        // Insert new user
        $insert_user = $pdo->prepare("
            INSERT INTO users (full_name, phone_number, location)
            VALUES (?, ?, ?)
        ");
        $insert_user->execute([$sender_name, $sender_phone, $sender_address]);

        $user_id = $pdo->lastInsertId();

    } else {

        // User exists
        $existingUser = $stmt->fetch(PDO::FETCH_ASSOC);
        $user_id = $existingUser['id'];

        // Update info
        $update_user = $pdo->prepare("
            UPDATE users
            SET full_name = ?, location = ?
            WHERE id = ?
        ");
        $update_user->execute([$sender_name, $sender_address, $user_id]);
    }

    // -------------------------------------
    // ✔ INSERT NEW SEND-ME REQUEST
    // -------------------------------------

    $insert = $pdo->prepare("
        INSERT INTO send_me (
            sender_name, sender_phone, sender_address,
            errand_message, partner_name, partner_phone,
            partner_location, partner_description, partner_photo
        )
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $insert->execute([
        $sender_name,
        $sender_phone,
        $sender_address,
        $errand,
        $partner_name,
        $partner_phone,
        $partner_location,
        $partner_description,
        $partner_photo
    ]);

    // $send_me_id = $pdo->lastInsertId();

    // analyze_entity_with_ai('send_me', $send_me_id);


    // -------------------------------------
    // 🎉 FORMATTED SUCCESS MESSAGE
    // -------------------------------------

    $response = [
        "status" => "success",
        "message" => "Your request has been submitted successfully. We will contact you shortly.",
        "details" => [
            "sender" => $sender_name,
            "phone"  => $sender_phone,
            "summary" => "Errand for '$partner_name' submitted on " . date("F j, Y, g:i a")
        ]
    ];

} catch (Exception $e) {
    $response['message'] = $e->getMessage();
}

echo json_encode($response);
