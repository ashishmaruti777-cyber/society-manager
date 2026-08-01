<?php
$config = require __DIR__ . '/../../Config/config.php';
$email = $email ?? '';
$demoOtp = $demoOtp ?? '';
?>
<?php if ($demoOtp): ?><div class="alert alert-info mb-3">ℹ️ <?= Lang::get('Demo OTP:') ?> <strong class="fs-5 tracking-wide"><?= Helpers::escape($demoOtp) ?></strong></div><?php endif; ?>
<form method="post" action="<?= Helpers::baseUrl('otp-login') ?>" class="auth-form">
    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
    <div class="auth-form-header">
        <h3>📱 <?= Lang::get('OTP Login') ?></h3>
        <p><?= Lang::get('Receive a code via email — no password needed.') ?></p>
    </div>
    <div class="form-group">
        <label>📧 <?= Lang::get('Email Address') ?></label>
        <div class="input-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" class="form-control" value="<?= Helpers::escape($email) ?>" placeholder="you@example.com" required>
        </div>
    </div>
    <div class="form-group">
        <label>🔢 <?= Lang::get('One-Time Code') ?> <small class="text-muted"><?= Lang::get('(leave blank to request)') ?></small></label>
        <input type="text" name="otp" class="form-control text-center fs-4 tracking-wide" placeholder="••••••" autofocus>
    </div>
    <button type="submit" class="auth-btn">📤 <?= Lang::get('Send / Verify OTP') ?></button>
</form>
