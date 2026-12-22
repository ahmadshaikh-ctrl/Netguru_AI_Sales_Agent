<?php
function requestData(): array
{
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        if ($raw === false || trim($raw) === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            errorResponse('Invalid JSON request body.', 400);
        }
        return $decoded;
    }
    return $_POST;
}

function requiredString(array $data, string $key, int $maxLength = 255): string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '') {
        errorResponse("The {$key} field is required.", 422);
    }
    if (mb_strlen($value) > $maxLength) {
        errorResponse("The {$key} field is too long.", 422);
    }
    return $value;
}

function optionalString(array $data, string $key, int $maxLength = 255): ?string
{
    $value = trim((string)($data[$key] ?? ''));
    if ($value === '') {
        return null;
    }
    if (mb_strlen($value) > $maxLength) {
        errorResponse("The {$key} field is too long.", 422);
    }
    return $value;
}

function positiveInt(array $data, string $key): int
{
    $value = filter_var($data[$key] ?? null, FILTER_VALIDATE_INT);
    if ($value === false || $value < 1) {
        errorResponse("The {$key} field must be a valid ID.", 422);
    }
    return (int)$value;
}

function validEmail(array $data, string $key = 'email'): string
{
    $email = requiredString($data, $key, 100);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        errorResponse("The {$key} field must be a valid email address.", 422);
    }
    return $email;
}

function oneOf(array $data, string $key, array $allowed): string
{
    $value = strtolower(requiredString($data, $key, 30));
    if (!in_array($value, $allowed, true)) {
        errorResponse("Invalid {$key} value.", 422, ['allowed' => $allowed]);
    }
    return $value;
}
