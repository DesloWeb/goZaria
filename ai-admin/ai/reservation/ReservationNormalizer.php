<?php
// /admin/ai/reservation/ReservationNormalizer.php

class ReservationNormalizer
{
    public function normalize(array $data): array
    {
        $reservation = $data['reservation'];
        $risk = $data['risk'];
        $insight = $data['insight'];
        $settings = $data['settings'];

        return [
            'entity_type' => 'reservation',
            'order_id' => (int) $reservation['id'],
            'status' => $reservation['status'],
            'created_at' => $reservation['created_at'],

            'customer' => [
                'full_name' => $reservation['full_name'],
                'phone' => $reservation['phone'],
                'location' => $reservation['location']
            ],

            'order_details' => [
                'order_type' => $reservation['order_type'],
                'order_place' => $reservation['order_place'],
                'plates' => (int) $reservation['plates'],
                'total_price' => (float) $reservation['total_price'],
                'deposit_amount' => (float) $reservation['deposit_amount']
            ],

            'risk' => [
                'risk_score' => $risk['risk_score'] ?? 0,
                'risk_flags' => isset($risk['risk_flags']) ? json_decode($risk['risk_flags'], true) : [],
                'risk_explanation' => $risk['explanation'] ?? null
            ],

            'previous_ai_insight' => $insight ? [
                'summary' => $insight['summary'],
                'recommendation' => $insight['recommendation']
            ] : null,

            'system_context' => [
                'currency' => $settings['currency'] ?? null,
                'default_location' => $settings['default_location'] ?? null
            ]
        ];
    }
}
