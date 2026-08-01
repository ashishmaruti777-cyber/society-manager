<div class="page-head">
    <div><h4>✅ <?= Lang::get('Visitor Management') ?></h4><small class="text-muted"><?= Lang::get('Track entries, deliveries, and generate QR passes') ?></small></div>
</div>
<div class="card" data-searchable data-col-search>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📅 <span class="fw-semibold"><?= Lang::get('Daily Visitor Details') ?></span>
        <span class="ms-auto"><?= Lang::get('Select date to view full day-wise report') ?></span>
    </div>
    <div class="card-body">
        <form method="get" action="<?= Helpers::baseUrl('visitors') ?>" class="row g-3 align-items-end">
            <div class="col-md-3"><label class="form-label">📆 <?= Lang::get('Date') ?></label><input type="date" name="date" class="form-control" value="<?= Helpers::escape($filterDate ?? date('Y-m-d')) ?>" required></div>
            <div class="col-md-3 d-flex gap-2">
                <button class="btn btn-primary"><i class="bi bi-search"></i> <?= Lang::get('Show Details') ?></button>
                <?php if ($filterDate): ?><a class="btn btn-success" href="<?= Helpers::baseUrl('reports/export/visitor_daily?date=' . urlencode($filterDate)) ?>" title="<?= Lang::get('Download CSV') ?>"><i class="bi bi-file-earmark-arrow-down"></i> <?= Lang::get('Export CSV') ?></a><?php endif; ?>
            </div>
        </form>

        <?php if ($filterDate): ?>
        <div class="row g-3 mt-1">
            <div class="col-md-3"><div class="border rounded p-3 text-center"><div class="fs-4 fw-bold text-primary"><?= $stats['total'] ?></div><small class="text-muted"><?= Lang::get('Total Visitors') ?></small></div></div>
            <div class="col-md-3"><div class="border rounded p-3 text-center"><div class="fs-4 fw-bold text-success"><?= $stats['inside'] ?></div><small class="text-muted"><?= Lang::get('Currently Inside') ?></small></div></div>
            <div class="col-md-3"><div class="border rounded p-3 text-center"><div class="fs-4 fw-bold text-secondary"><?= $stats['exited'] ?></div><small class="text-muted"><?= Lang::get('Exited') ?></small></div></div>
            <div class="col-md-3"><div class="border rounded p-3 text-center"><div class="fs-4 fw-bold text-warning"><?= (int)($stats['counts']['delivery'] ?? 0) ?></div><small class="text-muted"><?= Lang::get('Deliveries') ?></small></div></div>
        </div>

        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by name, phone, type, flat, resident, purpose, entry, exit, status...') ?>">

        <div class="table-responsive mt-3">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th>#</th><th>👤 <?= Lang::get('Name') ?></th><th>📞 <?= Lang::get('Phone') ?></th><th>🏷️ <?= Lang::get('Type') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>👨‍👩‍👧 <?= Lang::get('Resident') ?></th><th>📝 <?= Lang::get('Purpose') ?></th><th>⏰ <?= Lang::get('Entry') ?></th><th>🚪 <?= Lang::get('Exit') ?></th><th>📌 <?= Lang::get('Status') ?></th></tr>
                    <tr class="col-filters">
                        <th></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="1" placeholder="<?= Lang::get('Name...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="2" placeholder="<?= Lang::get('Phone...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="3" placeholder="<?= Lang::get('Type...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="4" placeholder="<?= Lang::get('Flat...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="5" placeholder="<?= Lang::get('Resident...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="6" placeholder="<?= Lang::get('Purpose...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="7" placeholder="<?= Lang::get('Entry...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="8" placeholder="<?= Lang::get('Exit...') ?>"></th>
                        <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="9" placeholder="<?= Lang::get('Status...') ?>"></th>
                    </tr>
                </thead>
                <tbody>
                <?php if (!count($visitors)): ?>
                <tr><td colspan="10" class="text-center py-4 text-muted"><?= Lang::get('No visitors on ') ?><?= Helpers::escape($filterDate) ?></td></tr>
                <?php endif; ?>
                <?php foreach ($visitors as $v): ?>
                <tr>
                    <td class="text-muted"><?= $v['id'] ?></td>
                    <td class="fw-semibold"><?= Helpers::escape($v['name']) ?></td>
                    <td><?= Helpers::escape($v['phone'] ?? '—') ?></td>
                    <td><span class="chip"><?= $v['visitor_type'] ?></span></td>
                    <td><?= Helpers::escape($v['flat_number'] ?? '—') ?></td>
                    <td><?= Helpers::escape($v['resident_name'] ?? '—') ?></td>
                    <td><?= Helpers::escape($v['purpose']) ?></td>
                    <td><small><?= date('d M Y, h:i A', strtotime($v['entry_time'])) ?></small></td>
                    <td><small><?= $v['exit_time'] ? date('d M Y, h:i A', strtotime($v['exit_time'])) : '—' ?></small></td>
                    <td><span class="badge bg-<?= $v['status']=='inside'?'success':'secondary' ?> bg-opacity-10 text-<?= $v['status']=='inside'?'success':'secondary' ?>"><?= $v['status'] == 'inside' ? '✅ ' . Lang::get('Inside') : '❌ ' . Lang::get('Exited') ?></span></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        🔑 <span class="fw-semibold"><?= Lang::get('Record Visitor Entry') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('visitor.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('visitors/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">👤 <?= Lang::get('Visitor Name') ?></label><input name="name" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label">📞 <?= Lang::get('Phone') ?></label><input name="phone" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">🏷️ <?= Lang::get('Type') ?></label><select name="visitor_type" class="form-select"><option value="guest">👤 <?= Lang::get('Guest') ?></option><option value="delivery">📦 <?= Lang::get('Delivery') ?></option><option value="cab">🚕 <?= Lang::get('Cab') ?></option><option value="vendor">🔧 <?= Lang::get('Vendor') ?></option><option value="other">📌 <?= Lang::get('Other') ?></option></select></div>
            <div class="col-md-2"><label class="form-label">🏠 <?= Lang::get('Flat') ?></label><select name="flat_id" class="form-select"><option value=""><?= Lang::get('— Select —') ?></option><?php foreach ($flats as $f): ?><option value="<?= $f['id'] ?>"><?= Helpers::escape($f['flat_number']) ?></option><?php endforeach; ?></select></div>
            <div class="col-md-3"><label class="form-label">📝 <?= Lang::get('Purpose') ?></label><input name="purpose" class="form-control" placeholder="<?= Lang::get('e.g. Meeting, Delivery') ?>"></div>
            <div class="col-12"><button class="btn btn-primary">➕ <?= Lang::get('Record Entry') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable data-col-search>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        🕐 <span class="fw-semibold"><?= Lang::get('Visitor Log') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($visitors) ?> <?= Lang::get('records') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by name, type, flat, purpose, entry, exit, status...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>👤 <?= Lang::get('Name') ?></th><th>🏷️ <?= Lang::get('Type') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>📝 <?= Lang::get('Purpose') ?></th><th>⏰ <?= Lang::get('Entry') ?></th><th>🚪 <?= Lang::get('Exit') ?></th><th>📌 <?= Lang::get('Status') ?></th><th>📱 <?= Lang::get('QR') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr>
                <tr class="col-filters">
                    <th></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="1" placeholder="<?= Lang::get('Name...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="2" placeholder="<?= Lang::get('Type...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="3" placeholder="<?= Lang::get('Flat...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="4" placeholder="<?= Lang::get('Purpose...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="5" placeholder="<?= Lang::get('Entry...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="6" placeholder="<?= Lang::get('Exit...') ?>"></th>
                    <th><input type="text" class="form-control form-control-sm col-search-input" data-col-index="7" placeholder="<?= Lang::get('Status...') ?>"></th>
                    <th></th>
                    <th></th>
                </tr></thead>
                <tbody>
                <?php if (!count($visitors)): ?><tr><td colspan="10" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No visitor records') ?></h6><p><?= Lang::get('Use the form above to record a visitor.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($visitors as $v): ?>
                <tr>
                    <td class="text-muted"><?= $v['id'] ?></td>
                    <td class="fw-semibold"><?= Helpers::escape($v['name']) ?></td>
                    <td><span class="chip"><?= $v['visitor_type'] ?></span></td>
                    <td><?= Helpers::escape($v['flat_number'] ?? '—') ?></td>
                    <td><?= Helpers::escape($v['purpose']) ?></td>
                    <td><small><?= $v['entry_time'] ?></small></td>
                    <td><small><?= $v['exit_time'] ?? '—' ?></small></td>
                    <td><span class="badge bg-<?= $v['status']=='inside'?'success':'secondary' ?> bg-opacity-10 text-<?= $v['status']=='inside'?'success':'secondary' ?>"><?= $v['status'] == 'inside' ? '✅ ' . Lang::get('Inside') : '❌ ' . Lang::get('Exited') ?></span></td>
                    <td><img id="qr<?= $v['id'] ?>" width="36" height="36" style="border-radius:6px" alt="<?= Lang::get('QR') ?>"><script>generateQR('<?= $v['qr_code'] ?>','qr<?= $v['id'] ?>')</script></td>
                    <td class="text-end"><?php if ($v['status']=='inside' && RBAC::can('visitor.edit')): ?><a href="<?= Helpers::baseUrl('visitors/exit/' . $v['id']) ?>" class="btn btn-sm btn-warning">🚪 <?= Lang::get('Mark Exit') ?></a><?php endif; ?></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
