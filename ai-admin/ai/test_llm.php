<?php
require_once __DIR__ . '/core/LLMClient.php';

try {
    $llm = new LLMClient();
    $response = $llm->sendPrompt('Explain PHP PDO in one sentence.');
    echo "<pre>$response</pre>";
} catch (Exception $e) {
    echo "<pre style='color:red'>" . $e->getMessage() . "</pre>";
}
