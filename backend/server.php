<?php

declare(strict_types=1);

if (PHP_SAPI === 'cli-server') {
    $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    $fullPath = __DIR__ . ($path ?: '/');

    if ($path !== false && $path !== null && $path !== '/' && file_exists($fullPath) && !is_dir($fullPath)) {
        return false;
    }
}

require_once __DIR__ . '/config/db.php';
require_once __DIR__ . '/routes/authRoutes.php';
require_once __DIR__ . '/routes/adminRoutes.php';
require_once __DIR__ . '/routes/userRoutes.php';

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
header('Access-Control-Max-Age: 3600');
header('Content-Type: application/json; charset=utf-8');

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(200);
    exit(0);
}

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';

if ($uri === '/') {
    echo json_encode(['message' => 'Placement Prep API is running...']);
    exit;
}

$db = getDbConnection();

$handled =
    handleAuthRoutes($method, $uri, $db)
    || handleAdminRoutes($method, $uri, $db)
    || handleUserRoutes($method, $uri, $db);

if (!$handled) {
    http_response_code(404);
    echo json_encode(['message' => 'Route not found']);
}
