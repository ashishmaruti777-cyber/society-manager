<div class="page-head">
    <div><h4>🏗️ <?= Lang::get('Edit Block / Tower') ?></h4><small class="text-muted"><?= Lang::get('Update block details') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Edit Block') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl('blocks/update/' . $block['id']) ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-4"><label class="form-label">🏘️ <?= Lang::get('Society') ?></label><select name="society_id" class="form-select" required><?php foreach ($societies as $s): ?><option value="<?= $s['id'] ?>" <?= $s['id']==$block['society_id']?'selected':'' ?>><?= Helpers::escape($s['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label">🏷️ <?= Lang::get('Name') ?></label><input name="name" class="form-control" value="<?= Helpers::escape($block['name']) ?>" required></div>
            <div class="col-md-2"><label class="form-label">📐 <?= Lang::get('Type') ?></label><select name="type" class="form-select"><option value="block" <?= $block['type']=='block'?'selected':'' ?>>🏗️ <?= Lang::get('Block') ?></option><option value="tower" <?= $block['type']=='tower'?'selected':'' ?>>🏢 <?= Lang::get('Tower') ?></option></select></div>
            <div class="col-md-2"><label class="form-label">📚 <?= Lang::get('Floors') ?></label><input type="number" name="total_floors" class="form-control" value="<?= $block['total_floors'] ?>" min="0"></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-primary px-4">✅ <?= Lang::get('Update') ?></button><a href="<?= Helpers::baseUrl('blocks') ?>" class="btn btn-secondary px-4">❌ <?= Lang::get('Cancel') ?></a></div>
        </form>
    </div>
</div>
