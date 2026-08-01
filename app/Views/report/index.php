<div class="page-head">
    <div><h4>📊 <?= Lang::get('Reports') ?></h4><small class="text-muted"><?= Lang::get('Export data for financial, occupancy, complaint and visitor reports') ?></small></div>
</div>
<div class="row g-3">
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="font-size:2.5rem;margin-bottom:.5rem">💰</div>
                <h6 class="fw-bold"><?= Lang::get('Financial Report') ?></h6>
                <p class="text-muted small"><?= Lang::get('All maintenance bills data') ?></p>
                <a href="<?= Helpers::baseUrl('reports/export/financial') ?>" class="btn btn-outline-primary w-100">⬇️ <?= Lang::get('Export CSV') ?></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="font-size:2.5rem;margin-bottom:.5rem">🏠</div>
                <h6 class="fw-bold"><?= Lang::get('Occupancy Report') ?></h6>
                <p class="text-muted small"><?= Lang::get('Vacant vs occupied flats') ?></p>
                <a href="<?= Helpers::baseUrl('reports/export/occupancy') ?>" class="btn btn-outline-success w-100">⬇️ <?= Lang::get('Export CSV') ?></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="font-size:2.5rem;margin-bottom:.5rem">⚠️</div>
                <h6 class="fw-bold"><?= Lang::get('Complaints Report') ?></h6>
                <p class="text-muted small"><?= Lang::get('All complaint records') ?></p>
                <a href="<?= Helpers::baseUrl('reports/export/complaint') ?>" class="btn btn-outline-warning w-100">⬇️ <?= Lang::get('Export CSV') ?></a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card text-center h-100">
            <div class="card-body py-4">
                <div style="font-size:2.5rem;margin-bottom:.5rem">✅</div>
                <h6 class="fw-bold"><?= Lang::get('Visitor Report') ?></h6>
                <p class="text-muted small"><?= Lang::get('Visitor entry and exit log') ?></p>
                <a href="<?= Helpers::baseUrl('reports/export/visitor') ?>" class="btn btn-outline-info w-100">⬇️ <?= Lang::get('Export CSV') ?></a>
            </div>
        </div>
    </div>
</div>
