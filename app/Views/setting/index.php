<div class="page-head">
    <div><h4>⚙️ <?= Lang::get('Settings') ?></h4><small class="text-muted"><?= Lang::get('Configure system preferences and defaults') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        🔧 <span class="fw-semibold"><?= Lang::get('System Preferences') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl('settings/save') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">💰 <?= Lang::get('Currency') ?></label><input name="currency" class="form-control" value="<?= Helpers::escape($settings['currency'] ?? 'INR') ?>"></div>
            <div class="col-md-3"><label class="form-label">🌐 <?= Lang::get('Language') ?></label><select name="language" class="form-select"><option value="en" <?= ($settings['language']??'en')=='en'?'selected':'' ?>>🇬🇧 <?= Lang::get('English') ?></option><option value="hi" <?= ($settings['language']??'')=='hi'?'selected':'' ?>>🇮🇳 हिन्दी</option><option value="gu" <?= ($settings['language']??'')=='gu'?'selected':'' ?>>🇮🇳 ગુજરાતી</option></select></div>
            <div class="col-md-3"><label class="form-label">🎨 <?= Lang::get('Default Theme') ?></label><select name="theme" class="form-select"><option value="light" <?= ($settings['theme']??'light')=='light'?'selected':'' ?>>☀️ <?= Lang::get('Light') ?></option><option value="dark" <?= ($settings['theme']??'')=='dark'?'selected':'' ?>>🌙 <?= Lang::get('Dark') ?></option><option value="ocean" <?= ($settings['theme']??'')=='ocean'?'selected':'' ?>>🌊 <?= Lang::get('Ocean') ?></option><option value="forest" <?= ($settings['theme']??'')=='forest'?'selected':'' ?>>🌲 <?= Lang::get('Forest') ?></option><option value="midnight" <?= ($settings['theme']??'')=='midnight'?'selected':'' ?>>🌌 <?= Lang::get('Midnight') ?></option></select></div>
            <div class="col-md-3"><label class="form-label">🧮 <?= Lang::get('Maintenance Rate (₹/sqft)') ?></label><input type="number" step="0.01" name="maintenance_rate" class="form-control" value="<?= Helpers::escape($settings['maintenance_rate'] ?? '10') ?>"></div>
            <div class="col-12"><button class="btn btn-primary">✅ <?= Lang::get('Save Settings') ?></button></div>
        </form>
    </div>
</div>
