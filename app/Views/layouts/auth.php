<?php
$theme = $_COOKIE['theme'] ?? 'light';
$darkThemes = ['dark', 'forest', 'midnight'];
$bsTheme = in_array($theme, $darkThemes, true) ? 'dark' : 'light';
$config = $config ?? require __DIR__ . '/../../Config/config.php';
?>
<!DOCTYPE html>
<html lang="<?= Lang::locale() ?>" data-bs-theme="<?= Helpers::escape($bsTheme) ?>" data-theme="<?= Helpers::escape($theme) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= Helpers::escape($title ?? 'Login') ?> &middot; <?= Helpers::escape($config['app']['name']) ?></title>
    <link href="<?= Helpers::asset('assets/css/bootstrap.min.css') ?>" rel="stylesheet">
    <link href="<?= Helpers::asset('assets/css/bootstrap-icons.css') ?>" rel="stylesheet">
    <link href="<?= Helpers::asset('assets/css/app.css') ?>" rel="stylesheet">
    <meta name="theme-color" content="#0f172a">
</head>
<body class="login-body">
<div class="login-wrapper">
    <div class="login-card">
        <div class="login-card-inner">
            <div class="login-logo">
                <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="9" rx="1"/>
                    <rect x="14" y="3" width="7" height="5" rx="1"/>
                    <rect x="14" y="12" width="7" height="9" rx="1"/>
                    <rect x="3" y="16" width="7" height="5" rx="1"/>
                </svg>
            </div>
            <?php if (!empty($success)): ?><div class="alert alert-success slide-up mb-3"><?= Helpers::escape($success) ?></div><?php endif; ?>
            <?php if (!empty($error)): ?><div class="alert alert-danger slide-up mb-3"><?= Helpers::escape($error) ?></div><?php endif; ?>
            <?= $content ?? '' ?>
        </div>
    </div>
</div>
<script src="<?= Helpers::asset('assets/js/bootstrap.bundle.min.js') ?>"></script>
</body>
</html>
