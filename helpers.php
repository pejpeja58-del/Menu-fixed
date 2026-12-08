<?php

ini_set('default_charset', 'UTF-8');

ini_set('display_errors', '0');

set_exception_handler(function (Throwable $error): void {
    error_log((string) $error);
    http_response_code(500);
    echo 'Ndodhi një gabim në server. Nëse sapo e instalove faqen, kontrollo config.php dhe a është importuar database.sql.';
});

function e($value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function format_price($price): string
{
    return number_format((float) $price, 2, ',', '.') . "\u{00A0}€";
}

function post_text(string $key): string
{
    $value = $_POST[$key] ?? '';
    if (!is_string($value)) {
        return '';
    }

    return (string) preg_replace('/^[\s\p{Z}\p{C}]+|[\s\p{Z}\p{C}]+$/u', '', $value);
}

function to_id($value): int
{
    $id = filter_var($value, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

    return $id === false ? 0 : $id;
}

function parse_price(string $input): ?string
{
    $input = str_replace(',', '.', $input);
    if (!preg_match('/^\d{1,6}(\.\d{1,2})?$/D', $input)) {
        return null;
    }

    return number_format((float) $input, 2, '.', '');
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
