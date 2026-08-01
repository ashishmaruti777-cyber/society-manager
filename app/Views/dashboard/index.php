<div class="page-head">
    <div><h4>📊 <?= Lang::get('Dashboard') ?></h4><small class="text-muted"><?= Lang::get('Overview of your society') ?></small></div>
</div>

<div class="dash-hero">
    <div class="dash-hero-bg"></div>
    <div class="dash-hero-content">
        <div>
            <div class="dash-hero-greet"><?= Lang::get('Namaste, ') ?><?= Helpers::escape($auth['name'] ?? 'Admin') ?> 👋</div>
            <div class="dash-hero-title"><?= Helpers::escape($societyName) ?></div>
            <div class="dash-hero-sub"><?= date('l, d F Y') ?> &middot; <?= Lang::get("Good to see you here. Here's what's happening today.") ?></div>
        </div>
        <div class="dash-hero-pills">
            <div class="pill"><span class="pill-ico">🧾</span><div><div class="pill-num"><?= $stats['pending_bills'] ?></div><div class="pill-lbl"><?= Lang::get('Pending Bills') ?></div></div></div>
            <div class="pill"><span class="pill-ico">✅</span><div><div class="pill-num"><?= $stats['todays_visitors'] ?></div><div class="pill-lbl"><?= Lang::get("Today's Visitors") ?></div></div></div>
            <div class="pill"><span class="pill-ico">👥</span><div><div class="pill-num"><?= $stats['inside_visitors'] ?></div><div class="pill-lbl"><?= Lang::get('Inside Now') ?></div></div></div>
        </div>
    </div>
</div>

<div class="row g-3 my-1">
    <div class="col-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="--kpi:#6366f1"><span>🏠</span></div>
            <div class="kpi-body">
                <div class="kpi-label"><?= Lang::get('Total Flats') ?></div>
                <div class="kpi-value"><?= $stats['total_flats'] ?></div>
                <div class="kpi-foot"><span class="text-success fw-semibold"><?= $stats['occupancy_pct'] ?>%</span> <?= Lang::get('occupied') ?> · <?= $stats['vacant_flats'] ?> <?= Lang::get('vacant') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="--kpi:#f59e0b"><span>🧾</span></div>
            <div class="kpi-body">
                <div class="kpi-label"><?= Lang::get('Pending Bills') ?></div>
                <div class="kpi-value"><?= $stats['pending_bills'] ?></div>
                <div class="kpi-foot"><span class="text-success fw-semibold"><?= $stats['collection_pct'] ?>%</span> <?= Lang::get('collection this month') ?></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="--kpi:#10b981"><span>✅</span></div>
            <div class="kpi-body">
                <div class="kpi-label"><?= Lang::get("Today's Visitors") ?></div>
                <div class="kpi-value"><?= $stats['todays_visitors'] ?></div>
                <div class="kpi-foot"><?= $stats['inside_visitors'] ?> <?= Lang::get('currently') ?> <span class="fw-semibold text-success"><?= Lang::get('inside') ?></span></div>
            </div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="kpi-card">
            <div class="kpi-icon" style="--kpi:#ef4444"><span>💰</span></div>
            <div class="kpi-body">
                <div class="kpi-label"><?= Lang::get('Net Balance (Month)') ?></div>
                <div class="kpi-value <?= $stats['net_balance'] < 0 ? 'text-danger' : 'text-success' ?>"><?= Helpers::formatCurrency($stats['net_balance']) ?></div>
                <div class="kpi-foot"><span class="fw-semibold text-success">+<?= Helpers::formatCurrency($stats['month_income']) ?></span> · <span class="fw-semibold text-danger">-<?= Helpers::formatCurrency($stats['month_expense']) ?></span></div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-8">
        <div class="card dash-card">
            <div class="dash-card-head">
                <div><div class="dash-card-title">📈 <?= Lang::get('Income vs Expense') ?></div><div class="dash-card-sub"><?= Lang::get('Last 6 months') ?></div></div>
                <span class="dash-chip income"><?= Lang::get('Income') ?></span><span class="dash-chip expense"><?= Lang::get('Expense') ?></span>
            </div>
            <div class="card-body">
                <canvas id="financeChart" height="110"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card dash-card h-100">
            <div class="dash-card-head">
                <div><div class="dash-card-title">📊 <?= Lang::get('Occupancy') ?></div><div class="dash-card-sub"><?= $stats['occupied_flats'] ?> <?= Lang::get('of') ?> <?= $stats['total_flats'] ?> <?= Lang::get('flats') ?></div></div>
            </div>
            <div class="card-body d-flex align-items-center justify-content-center">
                <div class="occupancy-wrap">
                    <canvas id="occupancyChart"></canvas>
                    <div class="occupancy-center"><div class="occ-pct"><?= $stats['occupancy_pct'] ?>%</div><div class="occ-lbl"><?= Lang::get('Occupied') ?></div></div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-lg-6">
        <div class="card dash-card h-100">
            <div class="dash-card-head">
                <div><div class="dash-card-title">🚪 <?= Lang::get('Visitors (Last 7 Days)') ?></div><div class="dash-card-sub"><?= Lang::get('Daily check-ins') ?></div></div>
            </div>
            <div class="card-body">
                <canvas id="visitorChart" height="100"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card dash-card h-100">
            <div class="dash-card-head">
                <div><div class="dash-card-title">💳 <?= Lang::get('Payment Methods') ?></div><div class="dash-card-sub"><?= Lang::get('This month') ?></div></div>
            </div>
            <div class="card-body">
                <?php if (!count($methodSplit)): ?>
                    <div class="text-center text-muted py-5"><?= Lang::get('No payments this month yet') ?></div>
                <?php else: ?>
                    <div class="method-chart-row">
                        <canvas id="methodChart" width="130" height="130"></canvas>
                        <div class="method-list">
                            <?php $total = array_sum(array_column($methodSplit, 'c')); foreach ($methodSplit as $m): ?>
                            <div class="method-item">
                                <span class="method-dot" style="--m:<?= Helpers::escape($m['method']) ?>"></span>
                                <span class="method-name"><?= ucfirst($m['method']) ?></span>
                                <span class="ms-auto fw-semibold"><?= Helpers::formatCurrency($m['s']) ?></span>
                                <span class="text-muted ms-2"><?= $total ? round($m['c'] / $total * 100) : 0 ?>%</span>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mt-1">
    <div class="col-12">
        <div class="card dash-card">
            <div class="dash-card-head">
                <div><div class="dash-card-title">🚪 <?= Lang::get('Recent Visitors — Full Details') ?></div><div class="dash-card-sub"><?= Lang::get('Latest') ?> <?= count($recentVisitors) ?> <?= Lang::get('entries') ?></div></div>
                <a href="<?= Helpers::baseUrl('visitors') ?>" class="btn btn-sm btn-outline-primary"><?= Lang::get('View all') ?></a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr><th>👤 <?= Lang::get('Name') ?></th><th>📞 <?= Lang::get('Phone') ?></th><th>🏷️ <?= Lang::get('Type') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>👨‍👩‍👧 <?= Lang::get('Resident') ?></th><th>📝 <?= Lang::get('Purpose') ?></th><th>⏰ <?= Lang::get('Entry') ?></th><th>🚪 <?= Lang::get('Exit') ?></th><th>📌 <?= Lang::get('Status') ?></th></tr>
                        </thead>
                        <tbody>
                        <?php if (!count($recentVisitors)): ?>
                        <tr><td colspan="9" class="text-center py-4 text-muted"><?= Lang::get('No visitors yet') ?></td></tr>
                        <?php endif; ?>
                        <?php foreach ($recentVisitors as $v): ?>
                        <tr>
                            <td class="fw-semibold"><?= Helpers::escape($v['name']) ?></td>
                            <td><?= Helpers::escape($v['phone'] ?? '—') ?></td>
                            <td><span class="chip"><?= Helpers::escape($v['visitor_type']) ?></span></td>
                            <td><?= Helpers::escape($v['flat_number'] ?? '—') ?></td>
                            <td><?= Helpers::escape($v['resident_name'] ?? '—') ?></td>
                            <td><?= Helpers::escape($v['purpose'] ?? '—') ?></td>
                            <td><small><?= date('d M, h:i A', strtotime($v['entry_time'])) ?></small></td>
                            <td><small><?= $v['exit_time'] ? date('d M, h:i A', strtotime($v['exit_time'])) : '—' ?></small></td>
                            <td><span class="badge bg-<?= $v['status']=='inside'?'success':'secondary' ?> bg-opacity-10 text-<?= $v['status']=='inside'?'success':'secondary' ?>"><?= $v['status']=='inside'?'✅ '.Lang::get('Inside'):'❌ '.Lang::get('Exited') ?></span></td>
                        </tr>
                        <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="<?= Helpers::asset('assets/js/chart.umd.min.js') ?>"></script>
<script>
<?php $darkThemes = ['dark', 'forest', 'midnight']; $chartTextColor = in_array($_COOKIE['theme'] ?? 'light', $darkThemes, true) ? '#94a3b8' : '#64748b'; ?>
new Chart(document.getElementById('financeChart'), {
    type: 'bar',
    data: { labels: <?= json_encode($months) ?>, datasets: [
        { label: <?= json_encode(Lang::get('Income')) ?>, data: <?= json_encode($incomeSeries) ?>, backgroundColor: 'rgba(16,185,129,.75)', borderRadius: 6, maxBarThickness: 26 },
        { label: <?= json_encode(Lang::get('Expense')) ?>, data: <?= json_encode($expenseSeries) ?>, backgroundColor: 'rgba(239,68,68,.7)', borderRadius: 6, maxBarThickness: 26 }
    ]},
    options: { responsive: true, maintainAspectRatio: false,
        scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,.15)' }, ticks: { color: '<?= $chartTextColor ?>' } } },
        plugins: { legend: { display: false } }
    }
});
new Chart(document.getElementById('occupancyChart'), {
    type: 'doughnut',
    data: { labels: [<?= json_encode(Lang::get('Occupied')) ?>, <?= json_encode(Lang::get('Vacant')) ?>], datasets: [{ data: [<?= $stats['occupied_flats'] ?>, <?= $stats['vacant_flats'] ?>], backgroundColor: ['#10b981', '#94a3b8'], borderWidth: 0, hoverOffset: 6 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '72%', plugins: { legend: { display: false } } }
});
new Chart(document.getElementById('visitorChart'), {
    type: 'line',
    data: { labels: <?= json_encode($visitorDays) ?>, datasets: [{ label: <?= json_encode(Lang::get('Visitors')) ?>, data: <?= json_encode($visitorSeries) ?>, borderColor: '#6366f1', backgroundColor: 'rgba(99,102,241,.12)', fill: true, tension: .4, pointRadius: 4, pointBackgroundColor: '#6366f1' }] },
    options: { responsive: true, maintainAspectRatio: false,
        scales: { x: { grid: { display: false } }, y: { beginAtZero: true, ticks: { precision: 0, color: '<?= $chartTextColor ?>' }, grid: { color: 'rgba(148,163,184,.15)' } } },
        plugins: { legend: { display: false } }
    }
});
<?php $methodColors = ['cash' => '#10b981', 'card' => '#6366f1', 'upi' => '#8b5cf6', 'netbanking' => '#06b6d4', 'cheque' => '#f59e0b']; ?>
new Chart(document.getElementById('methodChart'), {
    type: 'doughnut',
    data: { labels: <?= json_encode(array_column($methodSplit, 'method')) ?>, datasets: [{ data: <?= json_encode(array_column($methodSplit, 'c')) ?>, backgroundColor: <?= json_encode(array_map(fn($m) => $methodColors[$m] ?? '#64748b', array_column($methodSplit, 'method'))) ?>, borderWidth: 0, hoverOffset: 4 }] },
    options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { display: false } } }
});
</script>
<style>
.dash-card { height: calc(100% - 1px); }
.method-chart-row { display: flex; align-items: center; gap: 1.25rem; }
.method-chart-row canvas { flex-shrink: 0; }
.method-list { flex: 1; display: flex; flex-direction: column; gap: .55rem; }
.method-item { display: flex; align-items: center; gap: .5rem; font-size: .85rem; }
.method-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--m, #64748b); flex-shrink: 0; }
</style>
