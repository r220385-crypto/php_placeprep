<?php

declare(strict_types=1);

function loadEnv(string $envPath): array
{
    if (!file_exists($envPath)) {
        return [];
    }

    $vars = [];
    $lines = file($envPath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

    foreach ($lines as $line) {
        $line = trim($line);
        if ($line === '' || str_starts_with($line, '#')) {
            continue;
        }

        $parts = explode('=', $line, 2);
        if (count($parts) !== 2) {
            continue;
        }

        $key = trim($parts[0]);
        $value = trim($parts[1]);
        $vars[$key] = trim($value, "\"'");
    }

    return $vars;
}

function getDbConnection(): mysqli
{
    static $db = null;

    if ($db instanceof mysqli) {
        return $db;
    }

    $env = loadEnv(__DIR__ . '/../.env');

    $host = $env['DB_HOST'] ?? '127.0.0.1';
    $user = $env['DB_USER'] ?? 'root';
    $password = $env['DB_PASSWORD'] ?? '';
    $database = $env['DB_NAME'] ?? 'placement_preparation';

    $db = new mysqli($host, $user, $password, $database);

    if ($db->connect_error) {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'DB Error', 'error' => $db->connect_error]);
        exit;
    }

    $db->set_charset('utf8mb4');

    return $db;
}
