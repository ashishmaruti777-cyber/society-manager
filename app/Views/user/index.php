<div class="page-head">
    <div><h4>🔐 <?= Lang::get('Users & Roles') ?></h4><small class="text-muted"><?= Lang::get('Manage user accounts, roles and permissions') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        👤➕ <span class="fw-semibold"><?= Lang::get('Create New User') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('user.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('users/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">👤 <?= Lang::get('Name') ?></label><input name="name" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">✉️ <?= Lang::get('Email') ?></label><input type="email" name="email" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">📞 <?= Lang::get('Phone') ?></label><input name="phone" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">🏷️ <?= Lang::get('Role') ?></label><select name="role_id" class="form-select"><?php foreach ($roles as $r): ?><option value="<?= $r['id'] ?>"><?= Helpers::escape($r['name']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-2"><label class="form-label">🔑 <?= Lang::get('Password') ?></label><input type="password" name="password" class="form-control" placeholder="<?= Lang::get('default: changeme123') ?>"></div>
            <div class="col-12"><button class="btn btn-primary">➕ <?= Lang::get('Add User') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        👥 <span class="fw-semibold"><?= Lang::get('All Users') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($users) ?> <?= Lang::get('accounts') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by name, email, role...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>👤 <?= Lang::get('Name') ?></th><th>✉️ <?= Lang::get('Email') ?></th><th>🏷️ <?= Lang::get('Role') ?></th><th>📌 <?= Lang::get('Status') ?></th><th>🕐 <?= Lang::get('Last Login') ?></th></tr></thead>
                <tbody>
                <?php if (!count($users)): ?><tr><td colspan="6" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No users yet') ?></h6><p><?= Lang::get('Use the form above to create users.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($users as $u): ?>
                <tr><td class="text-muted"><?= $u['id'] ?></td><td class="fw-semibold"><?= Helpers::escape($u['name']) ?></td><td><?= Helpers::escape($u['email']) ?></td><td><span class="chip"><?= Helpers::escape($u['role']) ?></span></td><td><span class="badge bg-<?= $u['status']=='active'?'success':'danger' ?> bg-opacity-10 text-<?= $u['status']=='active'?'success':'danger' ?>"><?= $u['status'] == 'active' ? '✅ '.Lang::get('Active') : '❌ '.Lang::get('Inactive') ?></span></td><td><small><?= $u['last_login'] ?? '—' ?></small></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
