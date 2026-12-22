<?php
require_once __DIR__ . '/../includes/data.php';
$pageTitle = 'Dashboard'; $activePage = 'dashboard'; $breadcrumbGroup = 'Workspace';
$summary = $db ? (new DashboardModel($db))->summary() : [];
$todayMeetings = [];
$todayTasks = [];
$activeLeads = 0;
if ($db) {
    $activeLeads = (int)$db->query("SELECT COUNT(*) FROM leads WHERE status IN ('new','contacted','qualified')")->fetchColumn();
    $stmt = $db->query("SELECT m.meeting_id,m.title,m.scheduled_at,m.status,c.name AS company_name,s.full_name AS rep_name FROM meetings m JOIN customers cu ON cu.customer_id=m.customer_id JOIN companies c ON c.company_id=cu.company_id JOIN sales_reps s ON s.rep_id=m.rep_id WHERE DATE(m.scheduled_at)=CURDATE() AND m.status <> 'cancelled' ORDER BY m.scheduled_at LIMIT 4");
    $todayMeetings = $stmt->fetchAll();
    $stmt = $db->query("SELECT t.task_id,t.title,t.due_date,t.status,c.name AS company_name FROM follow_up_tasks t JOIN customers cu ON cu.customer_id=t.customer_id JOIN companies c ON c.company_id=cu.company_id WHERE t.due_date=CURDATE() AND t.status <> 'done' ORDER BY t.task_id LIMIT 4");
    $todayTasks = $stmt->fetchAll();
}
$stages = $summary['stage_summary'] ?? [];
$stageMap = [];
foreach ($stages as $row) $stageMap[$row['stage']] = $row;
$stageOrder = ['prospecting'=>'Prospecting','proposal'=>'Proposal','negotiation'=>'Negotiation','won'=>'Won','lost'=>'Lost'];
$stageColors = ['prospecting'=>'bar-blue','proposal'=>'bar-orange','negotiation'=>'bar-lilac','won'=>'bar-green','lost'=>'bar-muted'];
$stageTotals = array_map(fn($key) => (float)($stageMap[$key]['total_value'] ?? 0), array_keys($stageOrder));
$chartMax = max($stageTotals ?: [0]);
$chartMax = $chartMax > 0 ? $chartMax : 1;
$currency = fn($v) => moneyValue($v, true);
$openPipeline = (float)($summary['open_pipeline'] ?? 0);
$todayLabel = date('l, F j, Y');
$hour = (int)date('G');
$greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
require_once __DIR__ . '/../components/header.php';
require_once __DIR__ . '/../components/sidebar.php';
?>
<div class="app-main">
<?php require __DIR__ . '/../components/topbar.php'; ?>
<main class="page-content">
<?php if ($dbError): ?><div class="db-alert"><strong>Database connection failed.</strong><span><?= h($dbError) ?></span><small>Check backend/config/database.php and confirm that Apache and MySQL are running in XAMPP.</small></div><?php endif; ?>
<section class="welcome-row"><div><div class="eyebrow"><span class="eyebrow-line"></span><?= h(strtoupper($todayLabel)) ?></div><h1><?= h($greeting) ?>, <?= h(explode(' ', $profileName ?? 'there')[0]) ?> <span class="wave">✳</span></h1><p>Your sales workspace, updated from your database.</p></div><div class="welcome-actions"><span class="button button-light"><i data-lucide="database"></i> Live database data</span><a class="button button-primary" href="customers.php"><i data-lucide="plus"></i> View customers</a></div></section>
<section class="metric-grid">
    <article class="metric-card metric-card-dark"><div class="metric-top"><span class="metric-label">Total customers</span><span class="metric-icon icon-orange"><i data-lucide="users"></i></span></div><div class="metric-value"><?= number_format((int)($summary['total_customers'] ?? 0)) ?></div><div class="metric-bottom"><span class="metric-trend trend-up"><i data-lucide="database"></i> Live count</span><span class="metric-note">customer records</span></div><div class="metric-spark spark-orange"><svg viewBox="0 0 150 44" preserveAspectRatio="none"><path d="M0 37 C15 33 17 20 32 25 S55 35 69 19 S91 24 106 12 S130 15 150 2"/></svg></div></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-label">Active leads</span><span class="metric-icon icon-lilac"><i data-lucide="target"></i></span></div><div class="metric-value"><?= number_format($activeLeads) ?></div><div class="metric-bottom"><span class="metric-trend trend-neutral"><i data-lucide="activity"></i> Current status</span><span class="metric-note">new / contacted / qualified</span></div><div class="metric-spark spark-purple"><svg viewBox="0 0 150 44" preserveAspectRatio="none"><path d="M0 34 C18 36 22 15 37 23 S55 26 70 15 S91 23 108 9 S133 12 150 3"/></svg></div></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-label">Open pipeline</span><span class="metric-icon icon-green"><i data-lucide="chart-no-axes-combined"></i></span></div><div class="metric-value metric-currency"><?= h(moneyValue($openPipeline)) ?></div><div class="metric-bottom"><span class="metric-trend trend-up"><i data-lucide="database"></i> Live total</span><span class="metric-note">excluding won / lost</span></div><div class="metric-spark spark-green"><svg viewBox="0 0 150 44" preserveAspectRatio="none"><path d="M0 39 C17 30 22 31 35 25 S50 33 66 18 S90 25 104 15 S129 11 150 2"/></svg></div></article>
    <article class="metric-card"><div class="metric-top"><span class="metric-label">Pending approvals</span><span class="metric-icon icon-peach"><i data-lucide="shield-check"></i></span></div><div class="metric-value"><?= number_format((int)($summary['pending_approvals'] ?? 0)) ?></div><div class="metric-bottom"><span class="metric-trend trend-neutral"><i data-lucide="clock-3"></i> Needs review</span><span class="metric-note">AI actions</span></div><div class="metric-spark spark-peach"><svg viewBox="0 0 150 44" preserveAspectRatio="none"><path d="M0 35 C15 28 22 37 35 21 S52 30 67 17 S89 31 103 14 S133 21 150 4"/></svg></div></article>
</section>
<section class="dashboard-grid dashboard-grid-main">
<article class="panel pipeline-panel"><div class="panel-heading"><div><span class="section-kicker">SALES PERFORMANCE</span><h2>Pipeline overview</h2><p>Opportunity value grouped by its current stage.</p></div><span class="table-caption"><?= count($summary['stage_summary'] ?? []) ?> stages</span></div>
<div class="pipeline-chart"><div class="chart-y-labels"><span><?= h($currency($chartMax)) ?></span><span><?= h($currency($chartMax*.8)) ?></span><span><?= h($currency($chartMax*.6)) ?></span><span><?= h($currency($chartMax*.4)) ?></span><span><?= h($currency($chartMax*.2)) ?></span><span>$0</span></div><div class="chart-area"><div class="chart-grid-lines"><i></i><i></i><i></i><i></i><i></i><i></i></div>
<?php foreach ($stageOrder as $key=>$label): $value=(float)($stageMap[$key]['total_value'] ?? 0); $height=$value > 0 ? max(3, ($value/$chartMax)*82) : 0; ?><div class="bar-group" style="--bar-height:<?= h(number_format($height, 2, '.', '')) ?>%"><div class="bar-value"><?= h($currency($value)) ?></div><div class="bar <?= h($stageColors[$key]) ?>"></div><span><?= h($label) ?></span></div><?php endforeach; ?>
</div></div><div class="chart-legend"><span><i class="legend-dot dot-blue"></i> Prospecting</span><span><i class="legend-dot dot-orange"></i> Proposal</span><span><i class="legend-dot dot-lilac"></i> Negotiation</span><span><i class="legend-dot dot-green"></i> Won</span></div></article>
<article class="panel assistant-panel"><div class="assistant-heading"><div class="assistant-brand"><span class="assistant-orb"><i data-lucide="sparkles"></i></span><div><h2>Meet your AI copilot</h2><span><i class="status-pulse"></i> Connected to workspace data</span></div></div><span class="beta-tag">BETA</span></div><div class="assistant-visual"><div class="orb-glow"><div class="orb-core"><i data-lucide="sparkles"></i></div><span class="orb-ring ring-one"></span><span class="orb-ring ring-two"></span><span class="orb-star star-one">✦</span><span class="orb-star star-two">✧</span></div></div><div class="assistant-copy"><h3>Make your next move<br>your smartest one.</h3><p>Ask about your live pipeline, customers, or pending approvals.</p></div><a class="assistant-cta" href="ai-assistant.php">Chat with Netguru AI <i data-lucide="arrow-up-right"></i></a><div class="suggestion-chips"><button data-prompt="Summarize my sales pipeline" data-ai-prompt-link>Summarize my pipeline</button><button data-prompt="Show pending approvals" data-ai-prompt-link>Pending approvals</button></div></article>
</section>
<section class="dashboard-grid dashboard-grid-bottom">
<article class="panel table-panel"><div class="panel-heading compact-heading"><div><span class="section-kicker">DEAL TRACKER</span><h2>Recent opportunities</h2></div><a class="text-link" href="sales.php">View all <i data-lucide="arrow-up-right"></i></a></div><div class="table-wrap"><table class="data-table"><thead><tr><th>OPPORTUNITY</th><th>COMPANY</th><th>VALUE</th><th>STAGE</th><th>OWNER</th></tr></thead><tbody>
<?php foreach (($summary['recent_opportunities'] ?? []) as $i=>$op): ?><tr><td><div class="table-primary"><?= h($op['name']) ?></div><div class="table-secondary">#OP-<?= str_pad((string)$op['opportunity_id'], 3, '0', STR_PAD_LEFT) ?></div></td><td><?= h($op['company_name']) ?></td><td class="table-amount"><?= h(moneyValue($op['estimated_value'])) ?></td><td><span class="status-pill <?= h(statusClass($op['stage'])) ?>"><?= h(displayStatus($op['stage'])) ?></span></td><td><span class="owner-cell"><i class="avatar <?= h(avatarClass($i)) ?>"><?= h(initials($op['rep_name'])) ?></i> <?= h(explode(' ', $op['rep_name'])[0]) ?></span></td></tr><?php endforeach; ?>
<?php if (empty($summary['recent_opportunities'])): ?><tr><td colspan="5">No opportunity records found.</td></tr><?php endif; ?></tbody></table></div></article>
<article class="panel activity-panel"><div class="panel-heading compact-heading"><div><span class="section-kicker">STAY IN THE LOOP</span><h2>Today's agenda</h2></div><a class="icon-link" href="meetings.php"><i data-lucide="arrow-up-right"></i></a></div>
<?php foreach ($todayMeetings as $i=>$meeting): $time=new DateTime($meeting['scheduled_at']); ?><div class="agenda-item"><div class="agenda-time"><strong><?= h($time->format('h:i')) ?></strong><span><?= h($time->format('A')) ?></span></div><div class="agenda-indicator <?= $i%2 ? 'indicator-purple' : 'indicator-orange' ?>"></div><div class="agenda-details"><strong><?= h($meeting['title']) ?></strong><span><?= h($meeting['company_name']) ?> · <?= h($meeting['rep_name']) ?></span></div><span class="agenda-icon"><i data-lucide="video"></i></span></div><?php endforeach; ?>
<?php if (!$todayMeetings): ?><div class="empty-state-small">No meetings scheduled for today.</div><?php endif; ?>
<?php foreach ($todayTasks as $task): ?><div class="agenda-item"><div class="agenda-time"><strong>Task</strong><span>Today</span></div><div class="agenda-indicator indicator-orange"></div><div class="agenda-details"><strong><?= h($task['title']) ?></strong><span><?= h($task['company_name']) ?> · Follow-up</span></div><span class="agenda-icon"><i data-lucide="check-square"></i></span></div><?php endforeach; ?>
<div class="agenda-footer"><span><i data-lucide="alert-circle"></i> <?= (int)($summary['overdue_tasks'] ?? 0) ?> overdue tasks</span><a href="meetings.php">Open planner</a></div></article>
</section>
</main>
<?php require __DIR__ . '/../components/footer.php'; ?>
