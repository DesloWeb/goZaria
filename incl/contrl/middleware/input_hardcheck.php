<?php
// Trim, strip tags, and validate inputs
function sanitize_string(string $value, int $maxLength = 255): string
{
    $value = trim($value);
    $value = strip_tags($value); // remove HTML tags
    if (strlen($value) > $maxLength) {
        $value = substr($value, 0, $maxLength);
    }
    return $value;
}

function sanitize_phone(string $phone): string
{
    // Remove all non-numeric characters
    $phone = preg_replace('/\D+/', '', $phone);
    return $phone;
}

function sanitize_textarea(string $value, int $maxLength = 500): string
{
    $value = trim($value);
    $value = strip_tags($value); // remove HTML tags
    if (strlen($value) > $maxLength) {
        $value = substr($value, 0, $maxLength);
    }
    return $value;
}

function sanitize_int($value, int $min = 1, int $max = 1000): int
{
    $value = (int)$value;
    if ($value < $min) $value = $min;
    if ($value > $max) $value = $max;
    return $value;
}
