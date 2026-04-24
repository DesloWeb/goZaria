<?php

echo "STEP 1 OK<br>";

require_once __DIR__ . '/../load_env.php';
echo "STEP 2 OK<br>";

var_dump(getenv('LLM_API_KEY'));
exit;

require_once __DIR__ . '/reservation/ReservationAIService.php';
echo "STEP 3 OK<br>";

$service = new ReservationAIService();
echo "STEP 4 OK<br>";
