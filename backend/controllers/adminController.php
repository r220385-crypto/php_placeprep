<?php

declare(strict_types=1);

function adminJsonResponse(array $payload, int $status = 200): void
{
    http_response_code($status);
    echo json_encode($payload);
}

function uploadResource(mysqli $db, string $kind): void
{
    $fileField = $kind === 'video' ? 'video' : 'pdf';

    if (!isset($_FILES[$fileField]) || $_FILES[$fileField]['error'] !== UPLOAD_ERR_OK) {
        adminJsonResponse(['message' => 'No file uploaded'], 400);
        return;
    }

    $title = trim((string)($_POST['title'] ?? ''));
    $topic = trim((string)($_POST['topic'] ?? ''));

    $uploadDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $originalName = (string)$_FILES[$fileField]['name'];
    $ext = pathinfo($originalName, PATHINFO_EXTENSION);
    $filename = (string)time() . '_' . bin2hex(random_bytes(4)) . ($ext !== '' ? '.' . $ext : '');
    $targetPath = $uploadDir . $filename;

    if (!move_uploaded_file((string)$_FILES[$fileField]['tmp_name'], $targetPath)) {
        adminJsonResponse(['message' => 'File upload failed'], 500);
        return;
    }

    $dbPath = '/uploads/' . $filename;

    $sql = 'INSERT INTO resources (title, type, file_path, topic) VALUES (?, ?, ?, ?)';
    $stmt = $db->prepare($sql);
    if (!$stmt) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $type = $kind;
    $stmt->bind_param('ssss', $title, $type, $dbPath, $topic);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $msg = $kind === 'video' ? 'Video uploaded successfully!' : 'PDF uploaded successfully!';
    adminJsonResponse(['message' => $msg]);
}

function addQuestionController(mysqli $db): void
{
    $body = json_decode((string)file_get_contents('php://input'), true);
    if (!is_array($body)) {
        adminJsonResponse(['message' => 'Invalid request body'], 400);
        return;
    }

    $sql = 'INSERT INTO questions (question, option1, option2, option3, option4, correct_option, topic) VALUES (?, ?, ?, ?, ?, ?, ?)';

    $stmt = $db->prepare($sql);
    if (!$stmt) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $question = (string)($body['question'] ?? '');
    $option1 = (string)($body['option1'] ?? '');
    $option2 = (string)($body['option2'] ?? '');
    $option3 = (string)($body['option3'] ?? '');
    $option4 = (string)($body['option4'] ?? '');
    $correctOption = (int)($body['correct_option'] ?? 0);
    $topic = (string)($body['topic'] ?? '');

    $stmt->bind_param('sssssiss', $question, $option1, $option2, $option3, $option4, $correctOption, $topic);
    $ok = $stmt->execute();
    $stmt->close();

    if (!$ok) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    adminJsonResponse(['message' => 'Question saved successfully!']);
}

function getAllUsersController(mysqli $db): void
{
    $result = $db->query('SELECT * FROM users');
    if (!$result) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    adminJsonResponse($result->fetch_all(MYSQLI_ASSOC));
}

function getQuestionsCountController(mysqli $db): void
{
    $result = $db->query('SELECT COUNT(*) as count FROM questions');
    if (!$result) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    $row = $result->fetch_assoc();
    adminJsonResponse($row ?: ['count' => 0]);
}

function getAllResultsController(mysqli $db): void
{
    $result = $db->query('SELECT * FROM results');
    if (!$result) {
        adminJsonResponse(['message' => 'DB error'], 500);
        return;
    }

    adminJsonResponse($result->fetch_all(MYSQLI_ASSOC));
}
