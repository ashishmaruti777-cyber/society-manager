<div class="page-head">
    <div><h4>🏘️ <?= Lang::get('Societies') ?></h4><small class="text-muted"><?= Lang::get('Manage all registered societies and their details') ?></small></div>
    <?php if (RBAC::can('society.create')): ?><a href="<?= Helpers::baseUrl('societies/create') ?>" class="btn btn-primary">➕ <?= Lang::get('New Society') ?></a><?php endif; ?>
</div>

<div class="card" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('Registered Societies') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($societies) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by name, location, contact...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>🏢 <?= Lang::get('Name') ?></th><th>📍 <?= Lang::get('Location') ?></th><th>✉️ <?= Lang::get('Contact') ?></th><th>📜 <?= Lang::get('Registration') ?></th><th>📌 <?= Lang::get('Status') ?></th><th class="text-end">⚡ <?= Lang::get('Actions') ?></th></tr>
                </thead>
                <tbody>
                <?php if (!count($societies)): ?><tr><td colspan="7" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No societies registered') ?></h6><p><?= Lang::get('Click "New Society" to add one.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($societies as $s): ?>
                    <tr>
                        <td class="text-muted"><?= $s['id'] ?></td>
                        <td class="fw-semibold"><?= Helpers::escape($s['name']) ?></td>
                        <td><?= Helpers::escape($s['city']) ?>, <?= Helpers::escape($s['state']) ?></td>
                        <td><small><?= Helpers::escape($s['contact_email']) ?><br><?= Helpers::escape($s['contact_phone']) ?></small></td>
                        <td><span class="chip"><?= Helpers::escape($s['registration_no'] ?? '—') ?></span></td>
                        <td><span class="badge bg-<?= $s['status'] ? 'success' : 'danger' ?> bg-opacity-10 text-<?= $s['status'] ? 'success' : 'danger' ?>"><?= $s['status'] ? '✅ ' . Lang::get('Active') : '❌ ' . Lang::get('Inactive') ?></span></td>
                        <td class="text-end">
                            <?php if (RBAC::can('society.edit')): ?><a href="<?= Helpers::baseUrl('societies/edit/' . $s['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="<?= Lang::get('Edit') ?>">✏️</a><?php endif; ?>
                            <?php if (RBAC::can('society.delete')): ?><a href="<?= Helpers::baseUrl('societies/delete/' . $s['id']) ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>" onclick="return confirm('<?= Lang::get('Delete this society?') ?>')">🗑️</a><?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
