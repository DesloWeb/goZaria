<?php
// /admin/ai/reservation/ReservationFetcher.php

require_once '../../db.php';

class ReservationFetcher
{
    public function fetchReservationData(int $reservationId): array
    {
        global $pdo;

        // 1. Reservation
        $stmt = $pdo->prepare("SELECT * FROM reservations WHERE id = ?");
        $stmt->execute([$reservationId]);
        $reservation = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$reservation) {
            throw new Exception('Reservation not found');
        }

        // 2. Risk logs
        $stmt = $pdo->prepare("
            SELECT * FROM ai_risk_logs
            WHERE entity_type = 'reservation' AND entity_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$reservationId]);
        $risk = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. Previous AI insight
        $stmt = $pdo->prepare("
            SELECT * FROM ai_order_insights
            WHERE order_id = ?
            ORDER BY created_at DESC
            LIMIT 1
        ");
        $stmt->execute([$reservationId]);
        $insight = $stmt->fetch(PDO::FETCH_ASSOC);

        // 4. Settings
        $stmt = $pdo->query("
            SELECT setting_key, setting_value
            FROM settings
            WHERE setting_key IN ('currency', 'default_location')
        ");
        $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);

        return [
            'reservation' => $reservation,
            'risk' => $risk ?: null,
            'insight' => $insight ?: null,
            'settings' => $settings
        ];
    }
}
