<?php
// RECENT ACTIVITY — latest 6 combined items

$recent_activity = [];

try {
    // Fetch recent orders
    $sql = "SELECT 'order' AS type, id, full_name AS title, status, created_at 
            FROM orders 
            ORDER BY created_at DESC 
            LIMIT 3";
    $stmt = $pdo->query($sql);
    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch recent reservations
    $sql = "SELECT 'reservation' AS type, id, full_name AS title, status, created_at 
            FROM reservations 
            ORDER BY created_at DESC 
            LIMIT 3";
    $stmt = $pdo->query($sql);
    $reservations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /* // Fetch recent contact messages
    $sql = "SELECT 'message' AS type, id, name AS title, is_read AS status, created_at 
            FROM contact_us 
            ORDER BY created_at DESC 
            LIMIT 3";
    $stmt = $pdo->query($sql);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC); */

    // Merge all activity into one array
    $recent_activity = array_merge($orders, $reservations); //$messages

    // Sort all by date (descending)
    usort($recent_activity, function ($a, $b) {
        return strtotime($b['created_at']) - strtotime($a['created_at']);
    });

    // Limit to top 6 most recent
    $recent_activity = array_slice($recent_activity, 0, 6);

} catch (PDOException $e) {
    $recent_activity = [];
}
?>
