<?php

declare(strict_types=1);

require_once __DIR__ . '/../controllers/adminController.php';

function handleAdminRoutes(string $method, string $uri, mysqli $db): bool
{
    if ($method === 'POST' && $uri === '/api/admin/upload-video') {
        uploadResource($db, 'video');
        return true;
    }

    if ($method === 'POST' && $uri === '/api/admin/upload-pdf') {
        uploadResource($db, 'pdf');
        return true;
    }

    if ($method === 'POST' && $uri === '/api/admin/add-question') {
        addQuestionController($db);
        return true;
    }

    if ($method === 'GET' && $uri === '/api/admin/users') {
        getAllUsersController($db);
        return true;
    }

    if ($method === 'GET' && $uri === '/api/admin/questions-count') {
        getQuestionsCountController($db);
        return true;
    }

    if ($method === 'GET' && $uri === '/api/admin/results') {
        getAllResultsController($db);
        return true;
    }

    return false;
}
