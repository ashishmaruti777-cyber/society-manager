<div class="page-head">
    <div><h4>⚠️ <?= Lang::get('Complaints') ?></h4><small class="text-muted"><?= Lang::get('Manage resident complaints, assignments and resolution') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Raise New Complaint') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('complaint.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('complaints/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">🏠 <?= Lang::get('Flat') ?></label><select name="flat_id" class="form-select"><option value=""><?= Lang::get('— Select —') ?></option><?php foreach ($flats as $f): ?><option value="<?= $f['id'] ?>"><?= Helpers::escape($f['flat_number']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">📂 <?= Lang::get('Category') ?></label><select name="category_id" class="form-select"><option value=""><?= Lang::get('— Select —') ?></option><?php foreach ($categories as $c): ?><option value="<?= $c['id'] ?>"><?= Helpers::escape($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-4"><label class="form-label">📝 <?= Lang::get('Title') ?></label><input name="title" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">🔴 <?= Lang::get('Priority') ?></label><select name="priority" class="form-select"><option value="low">🟢 <?= Lang::get('Low') ?></option><option value="medium" selected>🟡 <?= Lang::get('Medium') ?></option><option value="high">🟠 <?= Lang::get('High') ?></option><option value="urgent">🔴 <?= Lang::get('Urgent') ?></option></select></div>
            <div class="col-12"><label class="form-label">📄 <?= Lang::get('Description') ?></label><textarea name="description" class="form-control" rows="2"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">➕ <?= Lang::get('Submit Complaint') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('Complaint History') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($complaints) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by title, flat, priority, status...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>📝 <?= Lang::get('Title') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>🔴 <?= Lang::get('Priority') ?></th><th>📌 <?= Lang::get('Status') ?></th><th>✅ <?= Lang::get('Update') ?></th></tr></thead>
                <tbody>
                <?php if (!count($complaints)): ?><tr><td colspan="6" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No complaints raised') ?></h6><p><?= Lang::get('Use the form above to raise a complaint.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($complaints as $c): ?>
                <tr>
                    <td class="text-muted"><?= $c['id'] ?></td>
                    <td class="fw-semibold"><?= Helpers::escape($c['title']) ?></td>
                    <td><?= Helpers::escape($c['flat_number'] ?? '—') ?></td>
                    <td>
                        <?php
                        $pClass = match($c['priority']) {
                            'urgent' => 'danger',
                            'high' => 'warning',
                            'medium' => 'info',
                            default => 'secondary'
                        };
                        ?>
                        <span class="badge bg-<?= $pClass ?> bg-opacity-10 text-<?= $pClass ?>"><?= Helpers::escape($c['priority']) ?></span>
                    </td>
                    <td><span class="badge bg-info bg-opacity-10 text-info"><?= Helpers::escape($c['status']) ?></span></td>
                    <td>
                        <?php if (RBAC::can('complaint.resolve')): ?>
                        <form method="post" action="<?= Helpers::baseUrl('complaints/update') ?>" class="d-flex gap-1">
                            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <select name="status" class="form-select form-select-sm" style="width:auto">
                                <option value="open" <?= $c['status']=='open'?'selected':'' ?>>📂 <?= Lang::get('Open') ?></option>
                                <option value="in_progress" <?= $c['status']=='in_progress'?'selected':'' ?>>🔄 <?= Lang::get('In Progress') ?></option>
                                <option value="resolved" <?= $c['status']=='resolved'?'selected':'' ?>>✅ <?= Lang::get('Resolved') ?></option>
                                <option value="closed" <?= $c['status']=='closed'?'selected':'' ?>>🔒 <?= Lang::get('Closed') ?></option>
                            </select>
                            <button class="btn btn-sm btn-success">✅</button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
