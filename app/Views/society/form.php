<div class="page-head">
    <div><h4>🏘️ <?= $society ? Lang::get('Edit Society') : Lang::get('New Society') ?></h4><small class="text-muted"><?= $society ? Lang::get('Update society details') : Lang::get('Register a new housing society') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white py-3">
        ℹ️ <span class="fw-semibold"><?= Lang::get('Society Details') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl($society ? 'societies/update' : 'societies/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <?php if ($society): ?><input type="hidden" name="id" value="<?= $society['id'] ?>"><?php endif; ?>
            <div class="col-md-6"><label class="form-label">🏢 <?= Lang::get('Society Name') ?></label><input name="name" class="form-control" value="<?= Helpers::escape($society['name'] ?? '') ?>" required></div>
            <div class="col-md-6"><label class="form-label">📜 <?= Lang::get('Registration No.') ?></label><input name="registration_no" class="form-control" value="<?= Helpers::escape($society['registration_no'] ?? '') ?>"></div>
            <div class="col-12"><label class="form-label">📍 <?= Lang::get('Address') ?></label><textarea name="address" class="form-control" rows="2"><?= Helpers::escape($society['address'] ?? '') ?></textarea></div>
            <div class="col-md-4"><label class="form-label">🏙️ <?= Lang::get('City') ?></label><input name="city" class="form-control" value="<?= Helpers::escape($society['city'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">🗺️ <?= Lang::get('State') ?></label><input name="state" class="form-control" value="<?= Helpers::escape($society['state'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">📮 <?= Lang::get('Pincode') ?></label><input name="pincode" class="form-control" value="<?= Helpers::escape($society['pincode'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">✉️ <?= Lang::get('Contact Email') ?></label><input type="email" name="contact_email" class="form-control" value="<?= Helpers::escape($society['contact_email'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">📞 <?= Lang::get('Contact Phone') ?></label><input name="contact_phone" class="form-control" value="<?= Helpers::escape($society['contact_phone'] ?? '') ?>"></div>
            <div class="col-12 d-flex gap-2">
                <button class="btn btn-primary px-4">✅ <?= Lang::get('Save') ?></button>
                <a href="<?= Helpers::baseUrl('societies') ?>" class="btn btn-secondary px-4">❌ <?= Lang::get('Cancel') ?></a>
            </div>
        </form>
    </div>
</div>
