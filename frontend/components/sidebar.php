<aside class="sidebar" id="sidebar">
    <a class="brand" href="dashboard.php" aria-label="Netguru dashboard">
        <span class="brand-mark"><span>N</span><i></i></span>
        <span class="brand-copy"><strong>netguru</strong><small>AI SALES AGENT</small></span>
    </a>

    <div class="workspace-switcher">
        <span class="workspace-avatar">N</span>
        <span><strong>Netguru Workspace</strong><small>Sales workspace</small></span>
        <i data-lucide="chevrons-up-down"></i>
    </div>

    <div class="nav-label">WORKSPACE</div>
    <nav class="side-nav" aria-label="Main navigation">
        <a class="nav-link <?= $activePage === 'dashboard' ? 'active' : '' ?>" href="dashboard.php"><i data-lucide="layout-dashboard"></i><span>Dashboard</span></a>
        <a class="nav-link <?= $activePage === 'customers' ? 'active' : '' ?>" href="customers.php"><i data-lucide="users"></i><span>Customers</span><span class="nav-count"><?= (int)($navCounts['customers'] ?? 0) ?></span></a>
        <a class="nav-link <?= $activePage === 'leads' ? 'active' : '' ?>" href="leads.php"><i data-lucide="target"></i><span>Leads</span><span class="nav-count"><?= (int)($navCounts['leads'] ?? 0) ?></span></a>
        <a class="nav-link <?= $activePage === 'sales' ? 'active' : '' ?>" href="sales.php"><i data-lucide="chart-no-axes-combined"></i><span>Opportunities</span></a>
    </nav>

    <div class="nav-label nav-label-spaced">ENGAGEMENT</div>
    <nav class="side-nav" aria-label="Engagement navigation">
        <a class="nav-link <?= $activePage === 'activities' ? 'active' : '' ?>" href="activities.php"><i data-lucide="messages-square"></i><span>Conversations</span></a>
        <a class="nav-link <?= $activePage === 'meetings' ? 'active' : '' ?>" href="meetings.php"><i data-lucide="calendar-days"></i><span>Meetings & Tasks</span></a>
    </nav>

    <div class="nav-label nav-label-spaced">INTELLIGENCE</div>
    <nav class="side-nav" aria-label="Intelligence navigation">
        <a class="nav-link <?= $activePage === 'ai' ? 'active' : '' ?>" href="ai-assistant.php"><i data-lucide="sparkles"></i><span>AI Assistant</span><span class="live-dot"></span></a>
        <a class="nav-link" href="ai-assistant.php#approvals"><i data-lucide="shield-check"></i><span>Approvals</span><?php if (($navCounts['approvals'] ?? 0) > 0): ?><span class="nav-alert"><?= (int)$navCounts['approvals'] ?></span><?php endif; ?></a>
    </nav>

    <div class="sidebar-bottom">
        <div class="sidebar-ai-card">
            <div class="mini-orb"><span></span></div>
            <strong>Your sales copilot</strong>
            <p>Turn everyday sales work into smarter decisions.</p>
            <a href="ai-assistant.php">Explore AI <i data-lucide="arrow-up-right"></i></a>
        </div>
        <a class="sidebar-help" href="mailto:25bscs052@gmail.com"><i data-lucide="circle-help"></i> Help & support</a>
        <!-- <div class="sidebar-version">NETGURU SALES <span>•</span> DEMO UI</div> -->
    </div>
</aside>
