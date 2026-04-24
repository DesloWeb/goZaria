<?php
/**
 * LLM Configuration for goZaria AI Admin
 * This file ONLY defines configuration values.
 * No logic, no API calls.
 */

return [
    'api_key' => getenv('LLM_API_KEY'),
    'endpoint' => getenv('LLM_API_ENDPOINT'),
    'model' => getenv('LLM_MODEL'),
    'timeout' => 30,
];
