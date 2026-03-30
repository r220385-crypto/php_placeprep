<?php

declare(strict_types=1);

require_once __DIR__ . '/../controllers/authController.php';

function handleAuthRoutes(string $method, string $uri, mysqli $db): bool
{
    if ($method === 'POST' && $uri === '/api/auth/login') {
        loginController($db);
        return true;
    }

    if ($method === 'POST' && $uri === '/api/auth/register') {
        registerController($db);
        return true;
    }

    return false;
}
