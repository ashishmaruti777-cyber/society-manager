<div class="page-head">
    <div><h4>🏠 <?= Lang::get('Edit Flat') ?></h4><small class="text-muted"><?= Lang::get('Update flat details') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Edit Flat') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl('flats/update/' . $flat['id']) ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">🏘️ <?= Lang::get('Society') ?></label><select name="society_id" class="form-select" required><?php foreach ($societies as $s): ?><option value="<?= $s['id'] ?>" <?= $s['id']==$flat['society_id']?'selected':'' ?>><?= Helpers::escape($s['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">🏗️ <?= Lang::get('Block') ?></label><select name="block_id" class="form-select" required><?php foreach ($blocks as $b): ?><option value="<?= $b['id'] ?>" <?= $b['id']==$flat['block_id']?'selected':'' ?>><?= Helpers::escape($b['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><label class="form-label">#️⃣ <?= Lang::get('Flat Number') ?></label><input name="flat_number" class="form-control" value="<?= Helpers::escape($flat['flat_number']) ?>" required></div>
            <div class="col-md-2"><label class="form-label">🏷️ <?= Lang::get('Type') ?></label><input name="type" class="form-control" value="<?= Helpers::escape($flat['type']) ?>"></div>
            <div class="col-md-2"><label class="form-label">📐 <?= Lang::get('Area (sqft)') ?></label><input type="number" step="0.01" name="area_sqft" class="form-control" value="<?= $flat['area_sqft'] ?>"></div>
            <div class="col-md-3"><label class="form-label">🚩 <?= Lang::get('Status') ?></label><select name="status" class="form-select"><option value="vacant" <?= $flat['status']=='vacant'?'selected':'' ?>>🏚️ <?= Lang::get('Vacant') ?></option><option value="occupied" <?= $flat['status']=='occupied'?'selected':'' ?>>👥 <?= Lang::get('Occupied') ?></option><option value="maintenance" <?= $flat['status']=='maintenance'?'selected':'' ?>>🔧 <?= Lang::get('Maintenance') ?></option></select></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-primary px-4">✅ <?= Lang::get('Update') ?></button><a href="<?= Helpers::baseUrl('flats') ?>" class="btn btn-secondary px-4">❌ <?= Lang::get('Cancel') ?></a></div>
        </form>
    </div>
</div>
