<div class="page-head">
    <div><h4>📁 <?= Lang::get('Documents') ?></h4><small class="text-muted"><?= Lang::get('Upload agreements, NOCs, certificates and files') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📤 <span class="fw-semibold"><?= Lang::get('Upload Document') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('document.upload')): ?>
        <form method="post" action="<?= Helpers::baseUrl('documents/upload') ?>" enctype="multipart/form-data" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-4"><label class="form-label">📝 <?= Lang::get('Title') ?></label><input name="title" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">📂 <?= Lang::get('Category') ?></label><select name="category" class="form-select"><option>📄 <?= Lang::get('Agreement') ?></option><option>📜 <?= Lang::get('NOC') ?></option><option>🏅 <?= Lang::get('Certificate') ?></option><option>📌 <?= Lang::get('Other') ?></option></select></div>
            <div class="col-md-3"><label class="form-label">📎 <?= Lang::get('File') ?></label><input type="file" name="file" class="form-control" required></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-primary w-100">📤 <?= Lang::get('Upload') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📄 <span class="fw-semibold"><?= Lang::get('Document Library') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($docs) ?> <?= Lang::get('files') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by title, category...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>📝 <?= Lang::get('Title') ?></th><th>📂 <?= Lang::get('Category') ?></th><th>📎 <?= Lang::get('File') ?></th><th>📅 <?= Lang::get('Uploaded') ?></th></tr></thead>
                <tbody>
                <?php if (!count($docs)): ?><tr><td colspan="5" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No documents uploaded') ?></h6><p><?= Lang::get('Use the form above to upload documents.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($docs as $d): ?>
                <tr><td class="text-muted"><?= $d['id'] ?></td><td class="fw-semibold"><?= Helpers::escape($d['title']) ?></td><td><span class="chip"><?= Helpers::escape($d['category']) ?></span></td><td><?php if ($d['file_path']): ?><a href="<?= Helpers::baseUrl($d['file_path']) ?>" class="btn btn-sm btn-outline-primary" target="_blank">👁️ <?= Lang::get('View') ?></a><?php else: ?><span class="text-muted">—</span><?php endif; ?></td><td><small><?= $d['created_at'] ?></small></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
