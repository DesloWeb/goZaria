<?php
include_once 'conn.php';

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
            deposit_amount DECIMAL(10,2),
            status VARCHAR(20) DEFAULT 'Pending',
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
            status VARCHAR(20) DEFAULT 'pending',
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

      $pdo->exec("
            CREATE TABLE IF NOT EXISTS send_me (
                id INT AUTO_INCREMENT PRIMARY KEY,
                sender_name VARCHAR(120) NOT NULL,
                sender_phone VARCHAR(20) NOT NULL,
                sender_address VARCHAR(255) NOT NULL,
                errand_message TEXT,
                partner_name VARCHAR(120) NOT NULL,
                partner_phone VARCHAR(120) NOT NULL,
                partner_location VARCHAR(150) NOT NULL,
                partner_description TEXT,
                partner_photo VARCHAR(255) NOT NULL,
                status ENUM('pending','accepted','completed','cancelled') DEFAULT 'pending',
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

      $pdo->exec("
            CREATE TABLE IF NOT EXISTS rider_profile (
                rider_name VARCHAR(120) NOT NULL,
                rider_phone VARCHAR(120) NOT NULL,
                rider_email VARCHAR(120) NOT NULL,
                rider_age VARCHAR(120) NOT NULL,
                rider_location VARCHAR(150) NOT NULL,
                rider_vehicle VARCHAR(150),
                rider_description TEXT,
                rider_photo VARCHAR(255) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

      $pdo->exec("
            CREATE TABLE IF NOT EXISTS ride_order (
            id INT AUTO_INCREMENT PRIMARY KEY,
            requester_name VARCHAR(120) NOT NULL,
            requester_phone VARCHAR(20) NOT NULL,
            requester_address VARCHAR(255) NOT NULL,
            rider_name VARCHAR(120) NOT NULL,
            rider_phone VARCHAR(120) NOT NULL,
            rider_location VARCHAR(150) NOT NULL,
            rider_vehicle VARCHAR(150),
            rider_description TEXT,
            rider_photo VARCHAR(255) NOT NULL,
            status ENUM('pending','accepted','completed','cancelled') DEFAULT 'pending',
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

      $pdo->exec("
            CREATE TABLE IF NOT EXISTS partner_profile (
            partner_name VARCHAR(120) NOT NULL,
            partner_phone VARCHAR(120) NOT NULL,
            partner_email VARCHAR(120) NOT NULL,
            partner_age VARCHAR(120) NOT NULL,
            partner_location VARCHAR(150) NOT NULL,
            partner_description TEXT,
            partner_photo VARCHAR(255) NOT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");     
        
        
      $pdo->exec("
            CREATE TABLE IF NOT EXISTS settings (
                id INT AUTO_INCREMENT PRIMARY KEY,
                setting_key VARCHAR(100) UNIQUE NOT NULL,
                setting_value TEXT NOT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            )
        ");        


      $pdo->exec("
            CREATE TABLE IF NOT EXISTS admins (
                id INT AUTO_INCREMENT PRIMARY KEY,
                username VARCHAR(80) NOT NULL UNIQUE,
                email VARCHAR(150) NOT NULL UNIQUE,
                password VARCHAR(255) NOT NULL,
                fullname VARCHAR(150),
                role VARCHAR(50) DEFAULT 'admin',
                last_login TIMESTAMP NULL DEFAULT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
            ");        


      $pdo->exec("
            CREATE TABLE ai_order_insights (
                id INT AUTO_INCREMENT PRIMARY KEY,
                order_id INT,
                risk_level ENUM('low','medium','high'),
                summary TEXT,
                explanations JSON,
                recommendation VARCHAR(255),
                model_version VARCHAR(50),
                source ENUM('auto','admin','batch'),
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");        


      $pdo->exec("
            CREATE TABLE ai_risk_logs (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    entity_type ENUM('send_me','order','reservation') NOT NULL,
                    entity_id INT NOT NULL,
                    risk_score INT DEFAULT 0,
                    risk_flags JSON NULL,
                    explanation TEXT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
                )
            ");
            
       $pdo->exec("
        CREATE TABLE IF NOT EXISTS request_logs (
                id INT AUTO_INCREMENT PRIMARY KEY,
                phone VARCHAR(20) DEFAULT NULL,
                ip_address VARCHAR(45) NOT NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        
    echo "✅ Database and tables ready.";
} catch (PDOException $e) {
    die('❌ Database error: ' . $e->getMessage());
}
?>
