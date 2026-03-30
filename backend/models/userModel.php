<?php

declare(strict_types=1);

function createUser(mysqli $db, array $user): bool
{
    $sql = 'INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)';

    $name = $user['name'] ?? '';
    $email = $user['email'] ?? '';
    $password = $user['password'] ?? '';
    $role = $user['role'] ?? 'user';

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        return false;
    }

    $stmt->bind_param('ssss', $name, $email, $password, $role);
    $ok = $stmt->execute();
    $stmt->close();

    return $ok;
}

function findUser(mysqli $db, string $email, string $password): ?array
{
    $sql = 'SELECT * FROM users WHERE email = ? AND password = ? LIMIT 1';

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param('ss', $email, $password);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    return $user ?: null;
}
