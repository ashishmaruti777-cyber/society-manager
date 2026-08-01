<div class="page-head">
    <div><h4>💾 <?= Lang::get('Daily Backup') ?></h4><small class="text-muted"><?= Lang::get('Database &amp; uploads backup management') ?></small></div>
</div>

<div class="row g-3">
    <div class="col-lg-7">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
                📦 <span class="fw-semibold"><?= Lang::get('Backups') ?></span>
                <span class="badge bg-white text-primary rounded-pill ms-auto"><?= count($backups) ?> <?= Lang::get('files') ?></span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>📄 <?= Lang::get('File') ?></th><th>🗓️ <?= Lang::get('Date') ?></th><th>📏 <?= Lang::get('Size') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr></thead>
                        <tbody>
                        <?php if (!count($backups)): ?>
                        <tr><td colspan="4" class="text-center py-5 text-muted"><span class="empty-icon">🗄️</span><h6><?= Lang::get('No backups yet') ?></h6><p><?= Lang::get('Click "Backup Now" to create your first backup.') ?></p></td></tr>
                        <?php endif; ?>
                        <?php foreach ($backups as $b): ?>
                        <tr>
                            <td class="fw-semibold"><?= Helpers::escape($b['name']) ?></td>
                            <td><small><?= Helpers::escape($b['date']) ?></small></td>
                            <td><?= number_format($b['size'] / 1024, 1) ?> KB</td>
                            <td class="text-end">
                                <a class="btn btn-sm btn-outline-primary" href="<?= Helpers::baseUrl('backup/download/' . urlencode($b['name'])) ?>" title="<?= Lang::get('Download') ?>"><i class="bi bi-download"></i></a>
                                <form method="post" action="<?= Helpers::baseUrl('backup/delete') ?>" class="d-inline" onsubmit="return confirm('<?= Lang::get('Delete this backup?') ?>');">
                                    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
                                    <input type="hidden" name="file" value="<?= Helpers::escape($b['name']) ?>">
                                    <button class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card mb-3">
            <div class="card-header bg-gradient-success text-white d-flex align-items-center gap-2 py-3">
                ⚡ <span class="fw-semibold"><?= Lang::get('Backup Now') ?></span>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3"><?= Lang::get('Create an instant backup of the database and uploaded files. Old backups are rotated automatically.') ?></p>
                <?php if (RBAC::can('backup.create')): ?>
                <form method="post" action="<?= Helpers::baseUrl('backup/run') ?>">
                    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
                    <button class="btn btn-success w-100"><i class="bi bi-file-earmark-arrow-up"></i> <?= Lang::get('Create Backup Now') ?></button>
                </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
                ⏰ <span class="fw-semibold"><?= Lang::get('Auto Daily Backup') ?></span>
            </div>
            <div class="card-body">
                <form method="post" action="<?= Helpers::baseUrl('backup/auto-save') ?>">
                    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="auto_backup_enabled" id="autoBackup" value="1" <?= $autoEnabled ? 'checked' : '' ?>>
                        <label class="form-check-label" for="autoBackup"><?= Lang::get('Enable automatic daily backup') ?></label>
                    </div>
                    <div class="row g-3">
                        <div class="col-6"><label class="form-label">🕑 <?= Lang::get('Time') ?></label><input type="time" name="auto_backup_time" class="form-control" value="<?= Helpers::escape($autoTime) ?>"></div>
                        <div class="col-6"><label class="form-label">🗄️ <?= Lang::get('Keep last') ?></label><input type="number" name="auto_backup_max" class="form-control" min="1" value="<?= (int) $autoMax ?>"></div>
                    </div>
                    <?php if ($lastRun): ?><div class="small text-muted mt-3">🕐 <?= Lang::get('Last auto backup:') ?> <?= Helpers::escape($lastRun) ?></div><?php endif; ?>
                    <button class="btn btn-primary w-100 mt-3"><i class="bi bi-check2"></i> <?= Lang::get('Save Settings') ?></button>
                </form>
                <hr>
                <div class="small text-muted">
                    <strong><?= Lang::get('Cron setup') ?></strong> — <?= Lang::get('add this to crontab for automatic daily backup:') ?>
                    <code class="d-block p-2 mt-1 bg-light border rounded">0 2 * * * php <?= Helpers::escape($config['paths']['root']) ?>backup_cron.php</code>
                </div>
            </div>
        </div>
    </div>
</div>
