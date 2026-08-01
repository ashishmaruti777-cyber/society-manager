<div class="page-head">
    <div><h4>👥 <?= Lang::get('Edit Resident') ?></h4><small class="text-muted"><?= Lang::get('Update resident details') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white py-3">
        ℹ️ <span class="fw-semibold"><?= Lang::get('Edit Resident') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl('residents/update/' . $resident['id']) ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-4"><label class="form-label">👔 <?= Lang::get('Type') ?></label><select name="type" class="form-select"><option value="owner" <?= $resident['type']=='owner'?'selected':'' ?>>👤 <?= Lang::get('Owner') ?></option><option value="tenant" <?= $resident['type']=='tenant'?'selected':'' ?>>🤝 <?= Lang::get('Tenant') ?></option></select></div>
            <div class="col-md-4"><label class="form-label">👤 <?= Lang::get('Name') ?></label><input name="name" class="form-control" value="<?= Helpers::escape($resident['name']) ?>" required></div>
            <div class="col-md-4"><label class="form-label">🏠 <?= Lang::get('Flat') ?></label><select name="flat_id" class="form-select" required><?php foreach ($flats as $f): ?><option value="<?= $f['id'] ?>" <?= $f['id']==$resident['flat_id']?'selected':'' ?>><?= Helpers::escape($f['flat_number']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-6"><label class="form-label">✉️ <?= Lang::get('Email') ?></label><input type="email" name="email" class="form-control" value="<?= Helpers::escape($resident['email'] ?? '') ?>"></div>
            <div class="col-md-6"><label class="form-label">📞 <?= Lang::get('Phone') ?></label><input name="phone" class="form-control" value="<?= Helpers::escape($resident['phone'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">💼 <?= Lang::get('Occupation') ?></label><input name="occupation" class="form-control" value="<?= Helpers::escape($resident['occupation'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">📱 <?= Lang::get('Emergency Contact') ?></label><input name="emergency_contact_name" class="form-control" value="<?= Helpers::escape($resident['emergency_contact_name'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">📞 <?= Lang::get('Emergency Phone') ?></label><input name="emergency_contact_phone" class="form-control" value="<?= Helpers::escape($resident['emergency_contact_phone'] ?? '') ?>"></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-primary px-4">✅ <?= Lang::get('Update') ?></button><a href="<?= Helpers::baseUrl('residents') ?>" class="btn btn-secondary px-4">❌ <?= Lang::get('Cancel') ?></a></div>
        </form>
    </div>
</div>
