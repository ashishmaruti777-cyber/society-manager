<?php
$config = require __DIR__ . '/../../Config/config.php';
?>
<form method="post" action="<?= Helpers::baseUrl('forgot') ?>" class="auth-form">
    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
    <div class="auth-form-header">
        <h3>🔄 <?= Lang::get('Reset Password') ?></h3>
        <p><?= Lang::get("We'll send a one-time code to your email.") ?></p>
    </div>
    <div class="form-group">
        <label>📧 <?= Lang::get('Email Address') ?></label>
        <div class="input-wrap">
            <span class="input-icon">✉️</span>
            <input type="email" name="email" class="form-control" placeholder="you@example.com" required autofocus>
        </div>
    </div>
    <button type="submit" class="auth-btn">📨 <?= Lang::get('Send Reset Code') ?></button>
</form>
