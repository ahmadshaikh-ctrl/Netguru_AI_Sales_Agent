<?php
function startAppSession(): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_name('NETGURU_SESSION');
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
}

function requireCsrf(array $data): void
{
    $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($data['csrf_token'] ?? '');
    $known = $_SESSION['csrf_token'] ?? '';
    if (!$known || !is_string($sent) || !hash_equals($known, $sent)) {
        errorResponse('Security token is missing or expired. Refresh the page and try again.', 419);
    }
}

function currentRep(PDO $pdo): array
{
    $stmt = $pdo->prepare('SELECT rep_id, full_name, email, role FROM sales_reps WHERE rep_id = ? LIMIT 1');
    $stmt->execute([DEMO_REP_ID]);
    $rep = $stmt->fetch();
    if (!$rep) {
        errorResponse('The configured demo sales representative was not found. Check DEMO_REP_ID in backend/config/app.php.', 500);
    }
    return $rep;
}

function requireManager(array $rep): void
{
    if (!in_array($rep['role'], ['admin', 'manager'], true)) {
        errorResponse('Only an admin or manager can review AI actions.', 403);
    }
}
