<?php

declare(strict_types=1);

function userJsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
}

function getResourcesController(mysqli $db): void
{
    $result = $db->query('SELECT * FROM resources ORDER BY created_at DESC');
    if (!$result) {
        userJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    userJsonResponse($result->fetch_all(MYSQLI_ASSOC));
}

function getQuestionsByTopicController(mysqli $db, string $topic): void
{
    $sql = 'SELECT * FROM questions WHERE topic = ? ORDER BY RAND() LIMIT 10';
    $stmt = $db->prepare($sql);

    if (!$stmt) {
        userJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $stmt->bind_param('s', $topic);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();

    userJsonResponse($rows);
}

function getResultsByUserController(mysqli $db, string $user): void
{
    $sql = 'SELECT * FROM results WHERE user = ? ORDER BY id';
    $stmt = $db->prepare($sql);

    if (!$stmt) {
        userJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $stmt->bind_param('s', $user);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();

    userJsonResponse($rows);
}

function saveResultController(mysqli $db): void
{
    $body = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($body)) {
        userJsonResponse(['message' => 'Invalid request body'], 400);
        return;
    }

    $email = (string)($body['email'] ?? '');
    $score = (int)($body['score'] ?? 0);
    $total = (int)($body['total'] ?? 0);

    $sql = 'INSERT INTO results (user, score, total) VALUES (?, ?, ?)';
    $stmt = $db->prepare($sql);

    if (!$stmt) {
        userJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $stmt->bind_param('sii', $email, $score, $total);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) {
        userJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    userJsonResponse(['message' => 'Result saved']);
}
