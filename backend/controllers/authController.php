<?php

declare(strict_types=1);

require_once __DIR__ . '/../models/userModel.php';

function readJsonBody(): array
{
    $raw = file_get_contents('php://input');
    if ($raw === false || trim($raw) === '') {
        return [];
    }

    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function jsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
}

function registerController(mysqli $db): void
{
    $body = readJsonBody();

    if (!isset($body['name'], $body['email'], $body['password'])) {
        jsonResponse(['message' => 'Missing required fields'], 400);
        return;
    }

    $ok = createUser($db, $body);

    if (!$ok) {
        jsonResponse(['message' => 'Registration failed'], 500);
        return;
    }

    jsonResponse(['message' => 'Registered successfully']);
}

function loginController(mysqli $db): void
{
    $body = readJsonBody();
    $email = (string)($body['email'] ?? '');
    $password = (string)($body['password'] ?? '');

    if ($email === '' || $password === '') {
        jsonResponse(['message' => 'Email and password required'], 400);
        return;
    }

    $user = findUser($db, $email, $password);

    if (!$user) {
        jsonResponse(['message' => 'Invalid credentials'], 401);
        return;
    }

    jsonResponse([
        'message' => 'Login successful',
        'role' => $user['role'] ?? 'user',
    ]);
}
