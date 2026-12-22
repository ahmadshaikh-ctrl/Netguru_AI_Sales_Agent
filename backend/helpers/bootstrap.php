<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/response.php';
require_once __DIR__ . '/request.php';
require_once __DIR__ . '/security.php';

startAppSession();

$allowedOrigin = $_SERVER['HTTP_ORIGIN'] ?? '';
$host = $_SERVER['HTTP_HOST'] ?? '';
if ($allowedOrigin !== '' && $host !== '') {
    $originHost = parse_url($allowedOrigin, PHP_URL_HOST);
    if ($originHost && ($originHost === 'localhost' || $originHost === '127.0.0.1' || $originHost === parse_url('http://' . $host, PHP_URL_HOST))) {
        header('Access-Control-Allow-Origin: ' . $allowedOrigin);
        header('Vary: Origin');
    }
}
header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token');
header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

try {
    $pdo = db();
    $currentRep = currentRep($pdo);
} catch (Throwable $e) {
    $message = API_DEBUG ? $e->getMessage() : 'Unable to connect to the database. Check backend/config/database.php.';
    errorResponse($message, 500);
}
