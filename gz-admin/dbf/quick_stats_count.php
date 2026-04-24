<?php
    // require_once '../admin-contrl/db.php';
    // QUICK STATS COUNTS
    try {
        // total items
        $stmt = $pdo->query("SELECT COUNT(*) FROM items");
        $total_items = $stmt->fetchColumn();

        // total orders
        $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
        $total_orders = $stmt->fetchColumn();

        // pending reservations
        $stmt = $pdo->query("SELECT COUNT(*) FROM reservations WHERE status='pending'");
        $pending_reservations = $stmt->fetchColumn();

        // total users
        $stmt = $pdo->query("SELECT COUNT(*) FROM users");
        $total_users = $stmt->fetchColumn();

        /* // unread contact messages
        $stmt = $pdo->query("SELECT COUNT(*) FROM contact_us WHERE is_read=0");
        $unread_messages = $stmt->fetchColumn(); */

    } catch (PDOException $e) {
        $total_items = $total_orders = $pending_reservations = $total_users = $unread_messages = 0;
    }
?>
