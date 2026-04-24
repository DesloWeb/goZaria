<?php
function honeypot_check(string $field = 'website')
{
    if (!empty($_POST[$field])) {
        http_response_code(403);
        echo json_encode([
            'status' => 'error',
            'message' => 'Bot detected'
        ]);
        exit;
    }
}
