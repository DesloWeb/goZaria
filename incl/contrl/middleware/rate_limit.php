<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to log request and check limits
function check_rate_limit(PDO $pdo, string $phone, string $ip): bool
{

    // Count requests by phone in last 5 minutes
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM request_logs
        WHERE phone = ? AND created_at > (NOW() - INTERVAL 5 MINUTE)
    ");
    $stmt->execute([$phone]);
    $phone_count = (int)$stmt->fetchColumn();

    if ($phone_count >= 3) {
        return false; // limit reached for this phone
    }

    // Count requests by IP in last 1 hour
    $stmt = $pdo->prepare("
        SELECT COUNT(*) FROM request_logs
        WHERE ip_address = ? AND created_at > (NOW() - INTERVAL 1 HOUR)
    ");
    $stmt->execute([$ip]);
    $ip_count = (int)$stmt->fetchColumn();

    if ($ip_count >= 10) {
        return false; // limit reached for this IP
    }

    // Log current request
    $stmt = $pdo->prepare("INSERT INTO request_logs (phone, ip_address) VALUES (?, ?)");
    $stmt->execute([$phone, $ip]);

    return true; // allowed
}
