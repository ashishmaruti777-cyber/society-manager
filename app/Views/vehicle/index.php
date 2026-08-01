<div class="page-head">
    <div><h4>🚗 <?= Lang::get('Vehicles') ?></h4><small class="text-muted"><?= Lang::get('Registered vehicles and parking slot allocation') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Register Vehicle') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('vehicle.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('vehicles/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">🔢 <?= Lang::get('Vehicle No.') ?></label><input name="vehicle_number" class="form-control" placeholder="GJ01AB1234" required></div>
            <div class="col-md-2"><label class="form-label">🚘 <?= Lang::get('Type') ?></label><select name="type" class="form-select"><option value="car">🚗 <?= Lang::get('Car') ?></option><option value="bike">🏍️ <?= Lang::get('Bike') ?></option><option value="other">📌 <?= Lang::get('Other') ?></option></select></div>
            <div class="col-md-3"><label class="form-label">🏠 <?= Lang::get('Flat') ?></label><select name="flat_id" class="form-select"><option value=""><?= Lang::get('— Select —') ?></option><?php foreach ($flats as $f): ?><option value="<?= $f['id'] ?>"><?= Helpers::escape($f['flat_number']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><label class="form-label">🅿️ <?= Lang::get('Parking Slot') ?></label><input name="parking_slot" class="form-control" placeholder="P-12"></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">➕ <?= Lang::get('Add') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('Vehicle Registry') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($vehicles) ?> <?= Lang::get('vehicles') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by vehicle no, type, flat...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>🔢 <?= Lang::get('Vehicle No.') ?></th><th>🚘 <?= Lang::get('Type') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>🅿️ <?= Lang::get('Parking Slot') ?></th></tr></thead>
                <tbody>
                <?php if (!count($vehicles)): ?><tr><td colspan="5" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No vehicles registered') ?></h6><p><?= Lang::get('Use the form above to register a vehicle.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($vehicles as $v): ?>
                <tr><td class="text-muted"><?= $v['id'] ?></td><td class="fw-semibold"><?= Helpers::escape($v['vehicle_number']) ?></td><td><span class="chip"><?= $v['type'] == 'car' ? '🚗' : ($v['type'] == 'bike' ? '🏍️' : '📌') ?> <?= Helpers::escape($v['type']) ?></span></td><td><?= Helpers::escape($v['flat_number'] ?? '—') ?></td><td><span class="badge bg-dark bg-opacity-10 text-dark">🅿️ <?= Helpers::escape($v['parking_slot'] ?? '—') ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
