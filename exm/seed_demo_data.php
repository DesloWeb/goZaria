<?php
include_once '../incl/contrl/conn.php';

try {
    // ✅ Create 'items' table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS items (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(100) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            image_url VARCHAR(255) NOT NULL,
            place_name VARCHAR(255) NOT NULL,
            location VARCHAR(255) NOT NULL,
            category VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ✅ Create 'reservations' table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS reservations (
            id INT AUTO_INCREMENT PRIMARY KEY,
            item_id INT NOT NULL,
            order_type VARCHAR(255) NOT NULL,
            order_place TEXT,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            location VARCHAR(255) NOT NULL,
            plates INT NOT NULL,
            total_price DECIMAL(10,2) NOT NULL,
            status VARCHAR(20) DEFAULT 'Pending',
            image_url VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ✅ Create 'orders' table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS orders (
            id INT AUTO_INCREMENT PRIMARY KEY,
            item_id INT NOT NULL,
            order_type VARCHAR(100) NOT NULL,
            order_place TEXT,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            drop_location TEXT NOT NULL,
            quantity INT NOT NULL,
            total_price DECIMAL(10,2) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
            FOREIGN KEY (item_id) REFERENCES items(id) ON DELETE CASCADE
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

    // ✅ Create 'users' table
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS users (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            phone_number VARCHAR(20) NOT NULL,
            location VARCHAR(150) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
    ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS contact_us (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(100) NOT NULL,
            email VARCHAR(150) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS reports (
            id INT AUTO_INCREMENT PRIMARY KEY,
            full_name VARCHAR(100) NOT NULL,
            phone VARCHAR(100) NOT NULL,
            email VARCHAR(150),
            issue_type VARCHAR(100) NOT NULL,
            message TEXT NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

    echo "✅ Tables created successfully.<br>";

    // ✅ Seed Data (Only if empty)
    $itemCount = $pdo->query("SELECT COUNT(*) FROM items")->fetchColumn();
    if ($itemCount == 0) {
        $pdo->exec("
            INSERT INTO items (name, description, price, image_url, place_name, location, category)
            VALUES
            ('Grilled Catfish', 'Deliciously seasoned catfish with pepper sauce', 3500.00, 'images/catfish.jpg', 'Fresh Market', 'Abuja', 'Food'),
            ('Chicken Wings', 'Crispy fried chicken wings with chili dip', 2500.00, 'images/wings.jpg', 'Fresh Market', 'Lagos', 'Food'),
            ('Jollof Rice', 'Classic Nigerian jollof rice with fried plantain', 2000.00, 'images/jollof.jpg', 'Fresh Market', 'Port Harcourt', 'Food'),
            ('Amala & Ewedu', 'Traditional Yoruba meal served with assorted meat', 1800.00, 'images/amala.jpg', 'Fresh Market', 'Ibadan', 'Food');
        ");
        echo "✅ Items seeded.<br>";
    }

    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    if ($userCount == 0) {
        $pdo->exec("
            INSERT INTO users (full_name, phone_number, location)
            VALUES
            ('John Doe', '08012345678', 'Abuja'),
            ('Jane Smith', '08087654321', 'Lagos'),
            ('Michael Johnson', '08123456789', 'Port Harcourt');
        ");
        echo "✅ Users seeded.<br>";
    }

    $orderCount = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
    if ($orderCount == 0) {
        $pdo->exec("
            INSERT INTO orders (item_id, order_type, order_place, full_name, phone, drop_location, quantity, total_price)
            VALUES
            (1, 'Delivery', 'Fresh Market Abuja', 'John Doe', '08012345678', 'Garki, Abuja', 2, 7000.00),
            (2, 'Takeaway', 'Fresh Market Lagos', 'Jane Smith', '08087654321', 'Lekki, Lagos', 1, 2500.00);
        ");
        echo "✅ Orders seeded.<br>";
    }

    $reservationCount = $pdo->query("SELECT COUNT(*) FROM reservations")->fetchColumn();
    if ($reservationCount == 0) {
        $pdo->exec("
            INSERT INTO reservations (item_id, order_type, order_place, full_name, phone, location, plates, total_price, deposit_amount, status)
            VALUES
            (3, 'Reservation', 'Fresh Market Port Harcourt', 'Michael Johnson', '08123456789', 'Rumuokoro', 3, 6000.00, 2000.00, 'Pending');
        ");
        echo "✅ Reservations seeded.<br>";
    }

    echo "<br>🎉 All done! Database and sample data are ready.";

} catch (PDOException $e) {
    die('❌ Database error: ' . $e->getMessage());
}
?>
