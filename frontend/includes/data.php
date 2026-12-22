<?php
/** Shared database access for server-rendered frontend pages. */
require_once __DIR__ . '/../../backend/config/app.php';
require_once __DIR__ . '/../../backend/config/database.php';
require_once __DIR__ . '/../../backend/helpers/security.php';
require_once __DIR__ . '/../../backend/models/Dashboard.php';
require_once __DIR__ . '/../../backend/models/Customer.php';
require_once __DIR__ . '/../../backend/models/Lead.php';
require_once __DIR__ . '/../../backend/models/Opportunity.php';
require_once __DIR__ . '/../../backend/models/Conversation.php';
require_once __DIR__ . '/../../backend/models/Meeting.php';
require_once __DIR__ . '/../../backend/models/FollowUpTask.php';
require_once __DIR__ . '/../../backend/models/AIAction.php';
require_once __DIR__ . '/../../backend/models/Reference.php';

function h(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
function initials(?string $name): string
{
    $parts = preg_split('/\s+/', trim((string)$name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
    return strtoupper(substr($parts[0] ?? 'N', 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : ''));
}
function avatarClass(int $index): string
{
    return ['avatar-purple','avatar-orange','avatar-green','avatar-blue','avatar-pink','avatar-yellow'][$index % 6];
}
function statusClass(?string $status): string
{
    $value = strtolower((string)$status);
    $allowed = ['active','confidential','new','contacted','qualified','converted','disqualified','prospecting','proposal','negotiation','won','lost','pending','pending_approval','in_progress','done','scheduled','completed','cancelled','approved','rejected'];
    return in_array($value, $allowed, true) ? 'status-' . str_replace('_', '-', $value) : 'status-neutral';
}
function displayStatus(?string $status): string
{
    return ucwords(str_replace('_', ' ', (string)$status));
}
function moneyValue(mixed $value, bool $compact = false): string
{
    $amount = (float)$value;
    if ($compact && abs($amount) >= 1000000) return '$' . number_format($amount / 1000000, 1) . 'm';
    if ($compact && abs($amount) >= 1000) return '$' . number_format($amount / 1000, 0) . 'k';
    return '$' . number_format($amount, 0);
}
function dateLabel(?string $value, string $format = 'M j, Y'): string
{
    if (!$value) return 'Not set';
    try { return (new DateTime($value))->format($format); } catch (Throwable) { return (string)$value; }
}
function relativeDate(?string $value): string
{
    if (!$value) return 'No date';
    try {
        $date = new DateTime($value);
        $today = new DateTime('today');
        $target = (clone $date)->setTime(0, 0);
        if ($target == $today) return 'Today';
        if ($target == (clone $today)->modify('+1 day')) return 'Tomorrow';
        if ($target == (clone $today)->modify('-1 day')) return 'Yesterday';
        return $date->format('M j');
    } catch (Throwable) { return (string)$value; }
}

$db = null;
$dbError = null;
$currentRep = null;
$csrfToken = '';
$navCounts = ['customers' => 0, 'leads' => 0, 'approvals' => 0];

try {
    startAppSession();
    $db = db();
    $currentRep = currentRep($db);
    $csrfToken = (string)($_SESSION['csrf_token'] ?? '');
    $navCounts['customers'] = (int)$db->query('SELECT COUNT(*) FROM customers')->fetchColumn();
    $navCounts['leads'] = (int)$db->query('SELECT COUNT(*) FROM leads')->fetchColumn();
    $navCounts['approvals'] = (int)$db->query("SELECT COUNT(*) FROM ai_actions WHERE status='pending_approval' AND requires_approval=1")->fetchColumn();
} catch (Throwable $e) {
    $dbError = $e->getMessage();
    $db = null;
}
