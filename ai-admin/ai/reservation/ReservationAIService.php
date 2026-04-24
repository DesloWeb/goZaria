<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>

<?php
// /admin/ai/reservation/ReservationAIService.php

require_once 'ReservationFetcher.php';
require_once 'ReservationNormalizer.php';
require_once 'ReservationPromptBuilder.php';
require_once '../core/LLMClient.php';
require_once '../core/AIResponseValidator.php';

class ReservationAIService
{
    public function explain(int $reservationId): array
    {
        // 1. Fetch
        $fetcher = new ReservationFetcher();
        $rawData = $fetcher->fetchReservationData($reservationId);

        // 2. Normalize
        $normalizer = new ReservationNormalizer();
        $canonical = $normalizer->normalize($rawData);

        // 3. Build prompt
        $promptBuilder = new ReservationPromptBuilder();
        $prompt = $promptBuilder->build($canonical);

        // 4. Call LLM
        $llm = new LLMClient();
        $response = $llm->sendPrompt($prompt);

        // 5. Validate
        $validator = new AIResponseValidator();
        return $validator->validate($response);
    }
}

require_once '../core/AIResponseLogger.php';

/* // after validation
$logger = new AIResponseLogger();
$logger->logReservationInsight(
    $reservationId,
    $validatedResponse,
    getenv('LLM_MODEL')
); */

