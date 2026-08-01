<?php
$config = require __DIR__ . '/../../Config/config.php';
$demoOtp = $demoOtp ?? '';
?>
<?php if ($demoOtp): ?><div class="alert alert-info mb-3">ℹ️ <?= Lang::get('Demo OTP:') ?> <strong class="fs-5 tracking-wide"><?= Helpers::escape($demoOtp) ?></strong></div><?php endif; ?>
<form method="post" action="<?= Helpers::baseUrl('reset') ?>" class="auth-form">
    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
    <div class="auth-form-header">
        <h3>🔑 <?= Lang::get('Set New Password') ?></h3>
        <p><?= Lang::get('Enter the code we sent and choose a new password.') ?></p>
    </div>
    <div class="form-group">
        <label>🔢 <?= Lang::get('One-Time Code') ?></label>
        <input type="text" name="otp" class="form-control text-center fs-4 tracking-wide" placeholder="••••••" required autofocus>
    </div>
    <div class="form-group">
        <label>🔐 <?= Lang::get('New Password') ?></label>
        <div class="input-wrap">
            <span class="input-icon">🔒</span>
            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
        </div>
    </div>
    <button type="submit" class="auth-btn">✅ <?= Lang::get('Reset Password') ?></button>
</form>
