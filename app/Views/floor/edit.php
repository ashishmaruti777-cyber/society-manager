<div class="page-head">
    <div><h4>📐 <?= Lang::get('Edit Floor') ?></h4><small class="text-muted"><?= Lang::get('Update floor details') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Edit Floor') ?></span>
    </div>
    <div class="card-body">
        <form method="post" action="<?= Helpers::baseUrl('floors/update/' . $floor['id']) ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-4"><label class="form-label">🏗️ <?= Lang::get('Block') ?></label><select name="block_id" class="form-select" required><?php foreach ($blocks as $b): ?><option value="<?= $b['id'] ?>" <?= $b['id']==$floor['block_id']?'selected':'' ?>><?= Helpers::escape($b['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">#️⃣ <?= Lang::get('Floor Number') ?></label><input type="number" name="floor_number" class="form-control" value="<?= (int)$floor['floor_number'] ?>" min="1" required></div>
            <div class="col-md-3"><label class="form-label">🏷️ <?= Lang::get('Name') ?></label><input name="name" class="form-control" value="<?= Helpers::escape($floor['name'] ?? '') ?>"></div>
            <div class="col-12 d-flex gap-2"><button class="btn btn-primary px-4">✅ <?= Lang::get('Update') ?></button><a href="<?= Helpers::baseUrl('floors') ?>" class="btn btn-secondary px-4">❌ <?= Lang::get('Cancel') ?></a></div>
        </form>
    </div>
</div>
