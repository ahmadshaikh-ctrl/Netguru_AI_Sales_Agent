<?php
function jsonResponse(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function successResponse(mixed $data = null, string $message = 'Success', int $status = 200): never
{
    jsonResponse(['success' => true, 'message' => $message, 'data' => $data], $status);
}

function errorResponse(string $message, int $status = 400, array $details = []): never
{
    jsonResponse(['success' => false, 'message' => $message, 'errors' => $details], $status);
}
