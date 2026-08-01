<?php
$auth = $auth ?? Auth::user();
$theme = $_COOKIE['theme'] ?? ($auth['theme'] ?? 'light');
$themeLabels = json_encode([
    'light' => Lang::get('Light'),
    'dark' => Lang::get('Dark'),
    'ocean' => Lang::get('Ocean'),
    'forest' => Lang::get('Forest'),
    'midnight' => Lang::get('Midnight'),
], JSON_UNESCAPED_UNICODE);
$darkThemes = ['dark', 'forest', 'midnight'];
$bsTheme = in_array($theme, $darkThemes, true) ? 'dark' : 'light';
$pageTitle = $pageTitle ?? ($title ?? 'Dashboard');
$notifCount = $notifCount ?? 0;
$initials = $initials ?? strtoupper(substr($auth['name'] ?? 'U', 0, 1));
$roleName = $roleName ?? ($auth['role_name'] ?? 'User');
$roleIcon = $roleIcon ?? '👤';
?>
<!DOCTYPE html>
<html lang="<?= Lang::locale() ?>" data-bs-theme="<?= Helpers::escape($bsTheme) ?>" data-theme="<?= Helpers::escape($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helpers::escape($pageTitle) ?> &middot; <?= Helpers::escape($config['app']['name']) ?></title>
    <link href="<?= Helpers::asset('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= Helpers::asset('assets/css/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= Helpers::asset('assets/css/app.css') ?>" rel="stylesheet">
    <link rel="manifest" href="<?= Helpers::asset('manifest.json') ?>">
    <meta name="theme-color" content="#6366f1">
</head>
<body>
<div class="app-wrapper">
    <?php if ($auth): ?>
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="sidebar-brand-icon">🏘️</div>
            <?= Helpers::escape($config['app']['name']) ?>
        </div>
        <nav class="sidebar-nav">
            <a href="<?= Helpers::baseUrl('dashboard') ?>" class="nav-link"><span class="nav-icon">📊</span> <?= Lang::get('Dashboard') ?></a>
            <a href="<?= Helpers::baseUrl('societies') ?>" class="nav-link"><span class="nav-icon">🏘️</span> <?= Lang::get('Societies') ?></a>
            <a href="<?= Helpers::baseUrl('blocks') ?>" class="nav-link"><span class="nav-icon">🏗️</span> <?= Lang::get('Blocks & Towers') ?></a>
            <a href="<?= Helpers::baseUrl('floors') ?>" class="nav-link"><span class="nav-icon">📐</span> <?= Lang::get('Floors') ?></a>
            <a href="<?= Helpers::baseUrl('flats') ?>" class="nav-link"><span class="nav-icon">🏠</span> <?= Lang::get('Flats') ?></a>
            <a href="<?= Helpers::baseUrl('residents') ?>" class="nav-link"><span class="nav-icon">👥</span> <?= Lang::get('Residents') ?></a>
            <a href="<?= Helpers::baseUrl('staff') ?>" class="nav-link"><span class="nav-icon">👔</span> <?= Lang::get('Staff') ?></a>
            <a href="<?= Helpers::baseUrl('visitors') ?>" class="nav-link"><span class="nav-icon">🚪</span> <?= Lang::get('Visitors') ?></a>
            <a href="<?= Helpers::baseUrl('vehicles') ?>" class="nav-link"><span class="nav-icon">🚗</span> <?= Lang::get('Vehicles') ?></a>
            <a href="<?= Helpers::baseUrl('complaints') ?>" class="nav-link"><span class="nav-icon">⚠️</span> <?= Lang::get('Complaints') ?></a>
            <a href="<?= Helpers::baseUrl('finance') ?>" class="nav-link"><span class="nav-icon">💰</span> <?= Lang::get('Finance') ?></a>
            <a href="<?= Helpers::baseUrl('notices') ?>" class="nav-link"><span class="nav-icon">📢</span> <?= Lang::get('Notices') ?></a>
            <a href="<?= Helpers::baseUrl('bookings') ?>" class="nav-link"><span class="nav-icon">📅</span> <?= Lang::get('Bookings') ?></a>
            <a href="<?= Helpers::baseUrl('documents') ?>" class="nav-link"><span class="nav-icon">📁</span> <?= Lang::get('Documents') ?></a>
            <a href="<?= Helpers::baseUrl('reports') ?>" class="nav-link"><span class="nav-icon">📈</span> <?= Lang::get('Reports') ?></a>
            <a href="<?= Helpers::baseUrl('backup') ?>" class="nav-link"><span class="nav-icon">💾</span> <?= Lang::get('Daily Backup') ?></a>
            <a href="<?= Helpers::baseUrl('users') ?>" class="nav-link"><span class="nav-icon">🔐</span> <?= Lang::get('Users & Roles') ?></a>
            <a href="<?= Helpers::baseUrl('settings') ?>" class="nav-link"><span class="nav-icon">⚙️</span> <?= Lang::get('Settings') ?></a>
        </nav>
        <div class="sidebar-profile">
            <div class="avatar"><?= Helpers::escape($initials) ?></div>
            <div>
                <div class="sp-name"><?= Helpers::escape($auth['name'] ?? '') ?></div>
                <div class="sp-role"><?= Helpers::escape($roleName) ?></div>
            </div>
        </div>
    </aside>
    <?php endif; ?>

    <div class="main-area">
        <?php if ($auth): ?>
        <header class="topbar">
            <button class="btn btn-sm btn-outline-secondary d-lg-none" id="toggleSidebar">☰</button>
            <h5 class="page-title d-none d-md-block"><?= Helpers::escape($pageTitle) ?></h5>
            <div class="search-box ms-auto">
                <span class="search-icon">🔍</span>
                <input type="text" id="globalSearch" placeholder="<?= Lang::get('Search anything...') ?>">
            </div>
            <button class="icon-btn" id="themeToggle" title="<?= Lang::get('Toggle theme') ?>" data-themes='<?= Helpers::escape($themeLabels) ?>'>🎨</button>
            <a href="<?= Helpers::baseUrl('notices') ?>" class="icon-btn" title="<?= Lang::get('Notifications') ?>">
                🔔<?php if ($notifCount): ?><span class="badge-dot"></span><?php endif; ?>
            </a>
            <div class="avatar-sm"><?= Helpers::escape($initials) ?></div>
            <a href="<?= Helpers::baseUrl('logout') ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Logout') ?>">🚪</a>
        </header>
        <?php endif; ?>

        <main class="content">
            <?php if (!empty($success)): ?><div class="d-none toast-data" data-type="success" data-msg="<?= Helpers::escape($success) ?>"></div><?php endif; ?>
            <?php if (!empty($error)): ?><div class="d-none toast-data" data-type="error" data-msg="<?= Helpers::escape($error) ?>"></div><?php endif; ?>
            <?= $content ?>
        </main>
    </div>
</div>

<div class="toast-stack" id="toastStack"></div>
<div id="loadingOverlay" class="loading-overlay d-none"><div class="spinner"></div></div>
<script src="<?= Helpers::asset('assets/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= Helpers::asset('assets/js/app.js') ?>"></script>
<?= $scripts ?? '' ?>
</body>
</html>
