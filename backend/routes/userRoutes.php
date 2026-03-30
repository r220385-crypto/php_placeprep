<?php

declare(strict_types=1);

require_once __DIR__ . '/../controllers/userController.php';

function handleUserRoutes(string $method, string $uri, mysqli $db): bool
{
    if ($method === 'GET' && $uri === '/api/user/resources') {
        getResourcesController($db);
        return true;
    }

    if ($method === 'POST' && $uri === '/api/user/save-result') {
        saveResultController($db);
        return true;
    }

    if ($method === 'GET' && preg_match('#^/api/user/questions/([^/]+)$#', $uri, $matches)) {
        $topic = urldecode($matches[1]);
        getQuestionsByTopicController($db, $topic);
        return true;
    }

    if ($method === 'GET' && preg_match('#^/api/user/results/([^/]+)$#', $uri, $matches)) {
        $user = urldecode($matches[1]);
        getResultsByUserController($db, $user);
        return true;
    }

    return false;
}
