<div class="page-head">
    <div><h4>📢 <?= Lang::get('Notices & Communication') ?></h4><small class="text-muted"><?= Lang::get('Publish notices, circulars, announcements and events') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Publish New Notice') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('notice.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('notices/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-5"><label class="form-label">📝 <?= Lang::get('Title') ?></label><input name="title" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">🏷️ <?= Lang::get('Type') ?></label><select name="type" class="form-select"><option value="notice">📢 <?= Lang::get('Notice') ?></option><option value="circular">📋 <?= Lang::get('Circular') ?></option><option value="announcement">📣 <?= Lang::get('Announcement') ?></option><option value="event">🎉 <?= Lang::get('Event') ?></option><option value="poll">📊 <?= Lang::get('Poll') ?></option></select></div>
            <div class="col-md-4"><label class="form-label">⏰ <?= Lang::get('Expires At (optional)') ?></label><input type="datetime-local" name="expires_at" class="form-control"></div>
            <div class="col-12"><label class="form-label">📄 <?= Lang::get('Body') ?></label><textarea name="body" class="form-control" rows="4" placeholder="<?= Lang::get('Write your notice here...') ?>"></textarea></div>
            <div class="col-12"><button class="btn btn-primary">📤 <?= Lang::get('Publish') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('Published Notices') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($notices) ?> <?= Lang::get('items') ?></span>
    </div>
    <div class="card-body">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search notices by title, type, content...') ?>">
        <?php if (!count($notices)): ?><div class="text-center py-5" style="color:#333"><span class="empty-icon">📭</span><h6><?= Lang::get('No notices yet') ?></h6><p><?= Lang::get('Publish your first notice using the form above.') ?></p></div><?php endif; ?>
        <div class="notice-list">
        <?php foreach ($notices as $n): ?>
        <div class="border-bottom pb-3 mb-3 notice-item">
            <div class="d-flex justify-content-between align-items-start">
                <div><span class="fw-semibold fs-6"><?= Helpers::escape($n['title']) ?></span> <span class="badge bg-primary bg-opacity-10 text-primary ms-2"><?= Helpers::escape($n['type']) ?></span></div>
                <small class="text-muted">🕐 <?= $n['published_at'] ?></small>
            </div>
            <div class="text-muted mt-1" style="white-space:pre-wrap"><?= nl2br(Helpers::escape($n['body'])) ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
