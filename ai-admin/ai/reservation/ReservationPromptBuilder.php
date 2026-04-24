<?php
// /admin/ai/reservation/ReservationPromptBuilder.php

class ReservationPromptBuilder
{
    public function build(array $canonicalData): string
    {
        return <<<PROMPT
SYSTEM:
You are an AI admin assistant for goZaria.
You explain reservation orders using ONLY the data provided.
Do not assume missing information.
Do not suggest actions beyond admin checks.

DATA:
{$this->prettyJson($canonicalData)}

TASK:
Explain this reservation order.
Highlight risks or unusual patterns.
Explain what the current status implies.
Suggest what a technical admin should verify.

OUTPUT FORMAT (JSON):
{
  "summary": "...",
  "risk_analysis": [],
  "status_interpretation": "...",
  "recommended_admin_checks": [],
  "confidence_level": "high | medium | low"
}
PROMPT;
    }

    private function prettyJson(array $data): string
    {
        return json_encode($data, JSON_PRETTY_PRINT);
    }
}
