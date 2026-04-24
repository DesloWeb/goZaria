<?php
    session_start();
    require_once 'db.php';
    require_once 'auth_check.php';

    /* 🔐 EXTRA SAFETY */
    if (!isset($_POST['confirm']) || $_POST['confirm'] !== 'YES_RESEED') {
        http_response_code(403);
        echo json_encode(['status'=>'error','message'=>'Unauthorized']);
        exit;
    }

    try {
    $pdo->beginTransaction();

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0");

    $tables = [
        'orders','reservations','items','users','contact_us',
        'reports','send_me','ride_order','rider_profile',
        'partner_profile','settings','admins'
    ];

    foreach ($tables as $table) {
        $pdo->exec("TRUNCATE TABLE `$table`");
    }

    /* ===============================
       ITEMS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO items (name, description, price, image_url, place_name, location, category)
            VALUES (
                'Food Item $i',
                'Delicious meal number $i prepared with local ingredients',
                " . (1500 + ($i * 200)) . ",
                'images/items/item_$i.jpg',
                'Restaurant $i',
                'Lagos Zone $i',
                '" . ($i % 2 == 0 ? 'Meals' : 'Grills') . "'
            )
        ");
    }

    /* ===============================
       USERS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO users (full_name, phone_number, location)
            VALUES (
                'User $i',
                '080100000$i',
                'Area $i, Lagos'
            )
        ");
    }

    /* ===============================
       RESERVATIONS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO reservations 
            (item_id, order_type, order_place, full_name, phone, location, plates, total_price, deposit_amount, status)
            VALUES (
                $i,
                'Dine-in',
                'Restaurant $i',
                'Customer $i',
                '090300000$i',
                'Lekki Phase $i',
                " . rand(1,5) . ",
                " . (5000 + ($i * 300)) . ",
                " . (2000 + ($i * 100)) . ",
                '" . ($i % 3 == 0 ? 'Confirmed' : 'Pending') . "'
            )
        ");
    }

    /* ===============================
       ORDERS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO orders 
            (item_id, order_type, order_place, full_name, phone, drop_location, quantity, total_price, status)
            VALUES (
                $i,
                'Delivery',
                'Kitchen $i',
                'Buyer $i',
                '070200000$i',
                'Ajah Block $i',
                " . rand(1,4) . ",
                " . (3000 + ($i * 250)) . ",
                '" . ($i % 2 == 0 ? 'completed' : 'pending') . "'
            )
        ");
    }

    /* ===============================
       CONTACT US (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO contact_us (full_name, phone, email, message)
            VALUES (
                'Visitor $i',
                '081900000$i',
                'visitor$i@mail.com',
                'This is enquiry message number $i'
            )
        ");
    }

    /* ===============================
       REPORTS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO reports (full_name, phone, email, issue_type, message)
            VALUES (
                'Reporter $i',
                '080500000$i',
                'report$i@mail.com',
                'Payment Issue',
                'Report message $i with details'
            )
        ");
    }

    /* ===============================
       RIDER PROFILES (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO rider_profile 
            (rider_name, rider_phone, rider_email, rider_age, rider_location, rider_vehicle, rider_description, rider_photo)
            VALUES (
                'Rider $i',
                '080700000$i',
                'rider$i@mail.com',
                " . (20 + $i) . ",
                'Ikeja Area $i',
                'Bike',
                'Experienced delivery rider $i',
                '../assets/images/male$i.jpg'
            )
        ");
    }

    /* ===============================
       RIDE ORDERS (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO ride_order
            (requester_name, requester_phone, requester_address, rider_name, rider_phone, rider_location, rider_vehicle, rider_description, rider_photo, status)
            VALUES (
                'Requester $i',
                '090800000$i',
                'Pickup Zone $i',
                'Rider $i',
                '080700000$i',
                'Ikeja',
                'Bike',
                'Fast rider',
                '../assets/images/male$i.jpg',
                '" . ($i % 3 == 0 ? 'completed' : 'pending') . "'
            )
        ");
    }

    /* ===============================
        SEND_ME (12)
    ================================ */
        for ($i = 1; $i <= 12; $i++) {
            $pdo->exec("
                INSERT INTO send_me (
                    sender_name,
                    sender_phone,
                    sender_address,
                    errand_message,
                    partner_name,
                    partner_phone,
                    partner_location,
                    partner_description,
                    partner_photo,
                    status
                ) VALUES (
                    'Sender $i',
                    '0809" . str_pad($i, 6, '0', STR_PAD_LEFT) . "',
                    'Sender Address $i, Lagos',
                    'Please help me deliver item number $i safely.',
                    'Partner $i',
                    '0816" . str_pad($i, 6, '0', STR_PAD_LEFT) . "',
                    'Surulere Area $i',
                    'Reliable delivery partner number $i',
                    '../assets/images/partner_$i.jpg',
                    '" . ($i % 4 == 0 ? 'completed' : ($i % 3 == 0 ? 'accepted' : 'pending')) . "'
                )
            ");
        }

    /* ===============================
       PARTNER PROFILES (12)
    =============================== */
    for ($i = 1; $i <= 12; $i++) {
        $pdo->exec("
            INSERT INTO partner_profile
            (partner_name, partner_phone, partner_email, partner_age, partner_location, partner_description, partner_photo)
            VALUES (
                'Partner $i',
                '081600000$i',
                'partner$i@mail.com',
                " . (25 + $i) . ",
                'Surulere $i',
                'Trusted partner business $i',
                '../assets/images/male$i.jpg'
            )
        ");
    }

    echo json_encode([
    'status' => 'success',
    'message' => 'Database reseeded successfully'
    ]);

    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1");
    $pdo->commit();

} catch (Exception $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode([
        'status'=>'error',
        'message'=>$e->getMessage()
    ]);
}

?>