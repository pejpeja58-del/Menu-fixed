<?php
function config(string $key, string $default = ''): string
{
    static $settings = null;

    if ($settings === null) {
        $file = dirname(__DIR__) . '/config.php';
        if (!is_file($file)) {
            http_response_code(500);
            exit('Mungon skedari config.php. Kopjo config.example.php si config.php dhe plotëso vlerat.');
        }
        $settings = require $file;
    }

    return (string) ($settings[$key] ?? $default);
}

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dsn = sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', config('db_host'), config('db_name'));

        try {
            $pdo = new PDO($dsn, config('db_user'), config('db_pass'), [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $error) {
            error_log('Lidhja me databazën dështoi: ' . $error->getMessage());
            http_response_code(500);
            exit('Nuk u arrit lidhja me databazën. Kontrollo vlerat te config.php.');
        }
    }

    return $pdo;
}
