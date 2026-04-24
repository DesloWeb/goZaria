<?php
// require_once 'db.php'; // must create $pdo (PDO connection)

try {
    $sql = "
        INSERT IGNORE INTO settings (setting_key, setting_value) VALUES
        ('app_name', 'goZaria'),
        ('support_phone', '+234000000000'),
        ('support_email', 'support@gozaria.com'),
        ('currency', '₦'),
        ('default_location', 'Nigeria'),
        ('theme_color', '#0f172a'),
        ('maintenance_mode', 'off'),
        ('default_order_status', 'pending'),
        ('default_reservation_status', 'Pending'),
        ('min_deposit_percent', '30'),
        ('auto_cancel_hours', '24'),
        ('enable_riders', 'on'),
        ('enable_partners', 'on'),
        ('auto_approve_riders', 'off'),
        ('auto_approve_partners', 'off');
    ";

    $pdo->exec($sql);

    echo "✅ Settings seeded successfully";

} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
