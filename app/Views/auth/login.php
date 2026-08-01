<?php
$requireOtp = $requireOtp ?? false;
$email = $email ?? '';
?>
<div class="login-header">
    <h2><?= Lang::get('Welcome Back') ?></h2>
    <p><?= Lang::get('Please login to your account') ?></p>
</div>
<form method="post" action="<?= Helpers::baseUrl('login') ?>" class="login-form">
    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
    <div class="login-input-group">
        <span class="login-input-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path><circle cx="12" cy="7" r="4"></circle></svg>
        </span>
        <input type="email" name="email" class="login-input" value="<?= Helpers::escape($email) ?>" placeholder="<?= Lang::get('Username') ?>" required autofocus>
    </div>
    <div class="login-input-group">
        <span class="login-input-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        </span>
        <input type="password" name="password" class="login-input" placeholder="<?= Lang::get('Password') ?>" <?= $requireOtp ? 'disabled' : '' ?> required>
    </div>
    <?php if ($requireOtp): ?>
    <div class="login-input-group">
        <span class="login-input-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect><path d="M7 11V7a5 5 0 0 1 10 0v4"></path></svg>
        </span>
        <input type="text" name="otp" class="login-input text-center" placeholder="<?= Lang::get('Two-Factor Code') ?>" inputmode="numeric" required autofocus>
    </div>
    <?php endif; ?>
    <div class="login-options">
        <label class="login-remember">
            <input type="checkbox" name="remember" value="1">
            <span><?= Lang::get('Remember Me') ?></span>
        </label>
        <a href="<?= Helpers::baseUrl('forgot') ?>" class="login-forgot"><?= Lang::get('Forgot Password?') ?></a>
    </div>
    <button type="submit" class="login-btn"><?= Lang::get('Login') ?></button>
    <div class="login-footer">
        <?= Lang::get("Don't have an account?") ?> <a href="<?= Helpers::baseUrl('otp-login') ?>"><?= Lang::get('Sign Up') ?></a>
    </div>
</form>
