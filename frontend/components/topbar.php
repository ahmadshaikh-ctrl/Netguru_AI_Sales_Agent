<header class="topbar">
    <button class="icon-button mobile-menu-button" id="mobileMenuButton" aria-label="Open menu"><i data-lucide="menu"></i></button>
    <div class="breadcrumb"><span><?= h($breadcrumbGroup ?? 'Workspace') ?></span><i data-lucide="chevron-right"></i><strong><?= h($pageTitle ?? 'Dashboard') ?></strong></div>
    <div class="topbar-actions">
        <label class="top-search"><i data-lucide="search"></i><input type="search" placeholder="Search this page..." data-global-search><kbd>⌘ K</kbd></label>
        <button class="icon-button notification-button" type="button" data-toast="You are all caught up."><i data-lucide="bell"></i><span></span></button>
        <div class="topbar-divider"></div>
        <button class="profile-button" type="button"><span class="profile-avatar"><?= h($profileInitials ?? 'NG') ?></span><span class="profile-meta"><strong><?= h($profileName ?? 'Netguru') ?></strong><small><?= h($profileRole ?? '') ?></small></span><i data-lucide="chevron-down"></i></button>
    </div>
</header>
