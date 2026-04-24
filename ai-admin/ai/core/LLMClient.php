<?php
// /admin/ai/core/LLMClient.php

declare(strict_types=1);

/**
 * Enable errors for LOCAL development (WAMP)
 * REMOVE or disable in production
 */
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

class LLMClient
{
    private string $apiKey;
    private string $endpoint;
    private string $model;

    public function __construct()
    {
        /**
         * STEP 1: Load environment variables
         * On Windows + WAMP, getenv() often returns EMPTY
         * unless variables are explicitly defined
         */


        require_once __DIR__ . '/../../vendor/autoload.php'; // path to Composer autoload

        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . '/../../');
        $dotenv->safeLoad();

        $this->apiKey   = getenv('LLM_API_KEY') ?: '';
        $this->endpoint = getenv('LLM_API_ENDPOINT') ?: '';
        $this->model    = getenv('LLM_MODEL') ?: ''; 


        /**
         * STEP 2: Validate config
         */
        if ($this->apiKey === '' || $this->endpoint === '' || $this->model === '') {
            throw new Exception(
                'LLM configuration is missing. 
Make sure LLM_API_KEY, LLM_API_ENDPOINT, and LLM_MODEL are defined.'
            );
        }
    }

    public function sendPrompt(string $prompt): string
        {
            $payload = [
                'model' => $this->model,
                'input' => [
                    [
                        'role' => 'user',
                        'content' => [
                            [
                                'type' => 'input_text',
                                'text' => $prompt
                            ]
                        ]
                    ]
                ]
            ];

            $ch = curl_init();

            curl_setopt_array($ch, [
                CURLOPT_URL            => $this->endpoint,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_POST           => true,
                CURLOPT_HTTPHEADER     => [
                    'Content-Type: application/json',
                    'Authorization: Bearer ' . $this->apiKey
                ],
                CURLOPT_POSTFIELDS     => json_encode($payload),
                CURLOPT_TIMEOUT        => 30,
                CURLOPT_SSL_VERIFYPEER => false,
                CURLOPT_SSL_VERIFYHOST => false,
            ]);

            $response = curl_exec($ch);

            if ($response === false) {
                throw new Exception('cURL error: ' . curl_error($ch));
            }

            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode >= 400) {
                throw new Exception("LLM HTTP $httpCode response: $response");
            }

            $data = json_decode($response, true);

            $text = '';

            foreach ($data['output'] as $item) {
                if ($item['type'] === 'message') {
                    foreach ($item['content'] as $content) {
                        if ($content['type'] === 'output_text') {
                            $text .= $content['text'];
                        }
                    }
                }
            }

            if ($text === '') {
                throw new Exception('No output_text found in LLM response');
            }

            return trim($text);
        }

}
