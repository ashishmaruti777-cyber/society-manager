<div class="page-head">
    <div><h4>📅 <?= Lang::get('Facility Bookings') ?></h4><small class="text-muted"><?= Lang::get('Book club house, hall, gym, pool and sports area') ?></small></div>
</div>
<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('New Booking Request') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('booking.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('bookings/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3"><label class="form-label">🏢 <?= Lang::get('Facility') ?></label><select name="facility" class="form-select"><option>🏛️ <?= Lang::get('Club House') ?></option><option>🏠 <?= Lang::get('Community Hall') ?></option><option>💪 <?= Lang::get('Gym') ?></option><option>🏊 <?= Lang::get('Swimming Pool') ?></option><option>🛏️ <?= Lang::get('Guest Room') ?></option><option>⚽ <?= Lang::get('Sports Area') ?></option></select></div>
            <div class="col-md-3"><label class="form-label">📅 <?= Lang::get('Date') ?></label><input type="date" name="booking_date" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">⏰ <?= Lang::get('Start Time') ?></label><input type="time" name="start_time" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">⏰ <?= Lang::get('End Time') ?></label><input type="time" name="end_time" class="form-control"></div>
            <div class="col-md-2"><label class="form-label">💰 <?= Lang::get('Amount (₹)') ?></label><input type="number" step="0.01" name="amount" class="form-control"></div>
            <div class="col-12"><button class="btn btn-primary">➕ <?= Lang::get('Request Booking') ?></button></div>
        </form>
        <?php endif; ?>
    </div>
</div>
<div class="card mt-4" data-searchable>
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('All Bookings') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto search-count"><?= count($bookings) ?> <?= Lang::get('requests') ?></span>
    </div>
    <div class="card-body pb-0">
        <input type="text" class="form-control table-search-input mb-3" placeholder="🔍 <?= Lang::get('Search by facility, date, status...') ?>">
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light"><tr><th>#</th><th>🏢 <?= Lang::get('Facility') ?></th><th>📅 <?= Lang::get('Date') ?></th><th>⏰ <?= Lang::get('Start') ?></th><th>⏰ <?= Lang::get('End') ?></th><th>💰 <?= Lang::get('Amount') ?></th><th>📌 <?= Lang::get('Status') ?></th></tr></thead>
                <tbody>
                <?php if (!count($bookings)): ?><tr><td colspan="7" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No bookings yet') ?></h6><p><?= Lang::get('Use the form above to make a booking.') ?></p></td></tr><?php endif; ?>
                <?php foreach ($bookings as $b): ?>
                <tr><td class="text-muted"><?= $b['id'] ?></td><td class="fw-semibold">🏢 <?= Helpers::escape($b['facility']) ?></td><td><?= $b['booking_date'] ?></td><td><?= $b['start_time'] ?></td><td><?= $b['end_time'] ?></td><td class="fw-semibold"><?= Helpers::formatCurrency($b['amount']) ?></td><td><span class="badge bg-<?= $b['status']=='confirmed'?'success':($b['status']=='cancelled'?'danger':'warning') ?> bg-opacity-10 text-<?= $b['status']=='confirmed'?'success':($b['status']=='cancelled'?'danger':'warning') ?>"><?= $b['status'] == 'confirmed' ? '✅ ' . Lang::get('Confirmed') : ($b['status'] == 'cancelled' ? '❌ ' . Lang::get('Cancelled') : '🟡 ' . Lang::get('Pending')) ?></span></td></tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
