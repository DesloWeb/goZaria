<?php
// /admin/ai/core/AIResponseLogger.php

require_once '../../db.php';

class AIResponseLogger
{
    public function logReservationInsight(
        int $reservationId,
        array $aiResponse,
        string $modelVersion
    ): void {
        global $pdo;

        $stmt = $pdo->prepare("
            INSERT INTO ai_order_insights
            (order_id, risk_level, summary, explanations, recommendation, model_version, source)
            VALUES (?, ?, ?, ?, ?, ?, 'admin')
        ");

        $riskLevel = $this->inferRiskLevel($aiResponse['confidence_level']);

        $stmt->execute([
            $reservationId,
            $riskLevel,
            $aiResponse['summary'],
            json_encode($aiResponse['risk_analysis']),
            implode('; ', $aiResponse['recommended_admin_checks']),
            $modelVersion
        ]);
    }

    private function inferRiskLevel(string $confidence): string
    {
        return match (strtolower($confidence)) {
            'high' => 'high',
            'medium' => 'medium',
            default => 'low'
        };
    }
}
