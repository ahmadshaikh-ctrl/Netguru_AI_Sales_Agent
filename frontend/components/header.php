<?php
$pageTitle = $pageTitle ?? 'Dashboard';
$activePage = $activePage ?? 'dashboard';
$subtitle = $subtitle ?? 'Here is what is happening across your sales workspace.';
$profileName = $currentRep['full_name'] ?? 'Database unavailable';
$profileRole = isset($currentRep['role']) ? ucfirst($currentRep['role']) : 'Check connection';
$profileInitials = initials($profileName);
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#171717">
    <meta name="csrf-token" content="<?= h($csrfToken ?? '') ?>">
    <meta name="backend-api" content="../../backend/api/index.php">
    <title><?= h($pageTitle) ?> | Netguru AI Sales Agent</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://unpkg.com/lucide@0.468.0/dist/umd/lucide.min.js" defer></script>
    <script src="../assets/js/script.js" defer></script>
</head>
<body>
<div class="app-shell">
