<?php
// /admin/ai/core/AIResponseValidator.php

class AIResponseValidator
{
    public function validate(string $rawResponse): array
    {
        $decoded = json_decode($rawResponse, true);

        if (!$decoded) {
            throw new Exception('AI response is not valid JSON');
        }

        $requiredKeys = [
            'summary',
            'risk_analysis',
            'status_interpretation',
            'recommended_admin_checks',
            'confidence_level'
        ];

        foreach ($requiredKeys as $key) {
            if (!array_key_exists($key, $decoded)) {
                throw new Exception("Missing AI response field: {$key}");
            }
        }

        if (!is_array($decoded['risk_analysis']) ||
            !is_array($decoded['recommended_admin_checks'])) {
            throw new Exception('AI response arrays are invalid');
        }

        return $decoded;
    }
}
