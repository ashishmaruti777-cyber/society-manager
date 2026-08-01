<div class="page-head">
    <div><h4>👔 <?= Lang::get('Staff') ?></h4><small class="text-muted"><?= Lang::get('Manage society staff, roles and attendance') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Add New Staff') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('staff.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('staff/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">👤 <?= Lang::get('Name') ?></label><input name="name" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">🏷️ <?= Lang::get('Role') ?></label><input name="role" class="form-control" placeholder="<?= Lang::get('Security, Watchman') ?>"></div>
            <div class="col-md-2"><label class="form-label">📞 <?= Lang::get('Phone') ?></label><input name="phone" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">💰 <?= Lang::get('Salary (₹)') ?></label><input type="number" step="0.01" name="salary" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">📅 <?= Lang::get('Join Date') ?></label><input type="date" name="join_date" class="form-control"></div>
            <div class="col-12"><button class="btn btn-primary">➕ <?= Lang::get('Add Staff') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        👤 <span class="fw-semibold"><?= Lang::get('All Staff Members') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($staff) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by name, role, phone...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>👤 <?= Lang::get('Name') ?></th><th>🏷️ <?= Lang::get('Role') ?></th><th>📞 <?= Lang::get('Phone') ?></th><th>💰 <?= Lang::get('Salary') ?></th><th>📅 <?= Lang::get('Joined') ?></th><th>📌 <?= Lang::get('Status') ?></th></tr></thead>
                <tbody>
                <?php if (!count($staff)): ?><tr><td colspan="7" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No staff added yet') ?></h6><p><?= Lang::get('Use the form above to add staff members.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($staff as $s): ?>
                <tr><td class="text-muted"><?= $s['id'] ?></td><td class="fw-semibold"><?= Helpers::escape($s['name']) ?></td><td><span class="chip"><?= Helpers::escape($s['role']) ?></span></td><td><?= Helpers::escape($s['phone']) ?></td><td class="fw-semibold"><?= Helpers::formatCurrency($s['salary']) ?></td><td><?= $s['join_date'] ?></td><td><span class="badge bg-<?= $s['status']=='active'?'success':'secondary' ?> bg-opacity-10 text-<?= $s['status']=='active'?'success':'secondary' ?>"><?= $s['status'] == 'active' ? '✅ '.Lang::get('Active') : '❌ '.Lang::get('Inactive') ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
