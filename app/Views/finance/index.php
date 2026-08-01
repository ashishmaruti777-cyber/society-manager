<div class="page-head">
    <div><h4>💰 <?= Lang::get('Finance &amp; Maintenance') ?></h4><small class="text-muted"><?= Lang::get('Billing, payments, expenses and financial reports') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📄 <span class="fw-semibold"><?= Lang::get('Generate Monthly Bills') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('bill.generate')): ?>
        <form method="post" action="<?= Helpers::baseUrl('finance/bill/generate') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">📅 <?= Lang::get('Billing Month') ?></label><input type="month" name="billing_month" class="form-control" value="<?= date('Y-m') ?>"></div>
            <div class="col-md-3"><label class="form-label">💰 <?= Lang::get('Amount per Flat (₹)') ?></label><input type="number" step="0.01" name="amount" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label">⏰ <?= Lang::get('Due Date') ?></label><input type="date" name="due_date" class="form-control"></div>
            <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">⚡ <?= Lang::get('Generate Bills') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="row g-3 mt-1">
    <div class="col-lg-7">
        <div class="card" data-searchable>
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
                🧾 <span class="fw-semibold"><?= Lang::get('Maintenance Bills') ?></span>
                <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($bills) ?> <?= Lang::get('bills') ?></span>
            </div>
            <div class="card-body pb-0">
                <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by flat, month, status...') ?>">
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light"><tr><th>🏠 <?= Lang::get('Flat') ?></th><th>📅 <?= Lang::get('Month') ?></th><th>💰 <?= Lang::get('Amount') ?></th><th>⚠️ <?= Lang::get('Late Fee') ?></th><th>📌 <?= Lang::get('Status') ?></th></tr></thead>
                        <tbody>
                        <?php if (!count($bills)): ?><tr><td colspan="5" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No bills yet') ?></h6><p><?= Lang::get('Generate bills using the form above.') ?></p></td></tr><?php endif; ?>
                        <?php foreach ($bills as $b): ?>
                        <tr><td class="fw-semibold"><?= Helpers::escape($b['flat_number']) ?></td><td><?= $b['billing_month'] ?></td><td class="fw-semibold"><?= Helpers::formatCurrency($b['amount']) ?></td><td><?= Helpers::formatCurrency($b['late_fee']) ?></td><td><span class="badge bg-<?= $b['status']=='paid'?'success':($b['status']=='overdue'?'danger':'warning') ?> bg-opacity-10 text-<?= $b['status']=='paid'?'success':($b['status']=='overdue'?'danger':'warning') ?>"><?= $b['status'] == 'paid' ? '✅ ' . Lang::get('Paid') : ($b['status'] == 'overdue' ? '🔴 ' . Lang::get('Overdue') : '🟡 ' . Lang::get('Pending')) ?></span></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
                👛 <span class="fw-semibold"><?= Lang::get('Record Payment') ?></span>
            </div>
            <div class="card-body">
                <?php if (RBAC::can('payment.record')): ?>
                <form method="post" action="<?= Helpers::baseUrl('finance/payment') ?>" class="row g-3">
                    <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
                    <div class="col-12"><label class="form-label">🧾 <?= Lang::get('Bill') ?></label><select name="bill_id" class="form-select"><?php foreach ($bills as $b): ?><option value="<?= $b['id'] ?>"><?= Helpers::escape($b['flat_number']) ?> — <?= $b['billing_month'] ?> (<?= Helpers::formatCurrency($b['amount']) ?>)</option><?php endforeach; ?></select></div>
                    <div class="col-6"><label class="form-label">💰 <?= Lang::get('Amount (₹)') ?></label><input type="number" step="0.01" name="amount" class="form-control" required></div>
                    <div class="col-6"><label class="form-label">💳 <?= Lang::get('Method') ?></label><select name="method" class="form-select"><option value="cash">💵 <?= Lang::get('Cash') ?></option><option value="upi">📱 <?= Lang::get('UPI') ?></option><option value="netbanking">🏦 <?= Lang::get('Net Banking') ?></option><option value="card">💳 <?= Lang::get('Card') ?></option><option value="cheque">📄 <?= Lang::get('Cheque') ?></option></select></div>
                    <div class="col-12"><button class="btn btn-success w-100">✅ <?= Lang::get('Record Payment') ?></button></div>
                </form>
                <?php endif; ?>
                <hr>
                <h6 class="fw-bold mb-2">🕐 <?= Lang::get('Recent Payments') ?></h6>
                <div class="table-responsive">
                    <table class="table table-sm">
                        <thead><tr><th>🧾 <?= Lang::get('Receipt') ?></th><th>💰 <?= Lang::get('Amount') ?></th><th>💳 <?= Lang::get('Method') ?></th><th>📥</th></tr></thead>
                        <tbody>
                        <?php if (!count($payments)): ?><tr><td colspan="4" class="text-center text-muted py-3"><?= Lang::get('No payments yet') ?></td></tr><?php endif; ?>
                        <?php foreach ($payments as $p): ?>
                        <tr><td class="text-muted"><span class="chip"><?= Helpers::escape($p['receipt_no'] ?? '—') ?></span></td><td class="fw-semibold"><?= Helpers::formatCurrency($p['amount']) ?></td><td><span class="badge bg-success bg-opacity-10 text-success"><?= $p['method'] ?></span></td><td><a class="btn btn-sm btn-outline-primary" href="<?= Helpers::baseUrl('finance/receipt/' . (int) $p['id']) ?>" target="_blank" title="<?= Lang::get('Download Receipt') ?>"><i class="bi bi-download"></i> <?= Lang::get('Copy') ?></a></td></tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
