<div class="page-head">
    <div><h4>🏠 <?= Lang::get('Flats') ?></h4><small class="text-muted"><?= Lang::get('Manage flats across blocks') ?></small></div>
</div>

<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Add New Flat') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('flat.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('flats/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3">
                <label class="form-label">🏘️ <?= Lang::get('Society') ?></label>
                <select name="society_id" class="form-select" required>
                    <option value=""><?= Lang::get('Select Society') ?></option>
                    <?php foreach ($societies as $s): ?><option value="<?= $s['id'] ?>"><?= Helpers::escape($s['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">🏗️ <?= Lang::get('Block') ?></label>
                <select name="block_id" class="form-select" required>
                    <option value=""><?= Lang::get('Select Block') ?></option>
                    <?php foreach ($blocks as $b): ?><option value="<?= $b['id'] ?>"><?= Helpers::escape($b['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">#️⃣ <?= Lang::get('Flat Number') ?></label>
                <input name="flat_number" class="form-control" placeholder="<?= Lang::get('e.g. 101') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">🏷️ <?= Lang::get('Type') ?></label>
                <input name="type" class="form-control" placeholder="2BHK">
            </div>
            <div class="col-md-2">
                <label class="form-label">📐 <?= Lang::get('Area (sqft)') ?></label>
                <input type="number" step="0.01" name="area_sqft" class="form-control" placeholder="<?= Lang::get('e.g. 1200') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">🚩 <?= Lang::get('Status') ?></label>
                <select name="status" class="form-select">
                    <option value="vacant">🏚️ <?= Lang::get('Vacant') ?></option>
                    <option value="occupied">👥 <?= Lang::get('Occupied') ?></option>
                    <option value="maintenance">🔧 <?= Lang::get('Maintenance') ?></option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-primary w-100">➕ <?= Lang::get('Add') ?></button>
            </div>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('All Flats') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto"><?= count($flats) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-filter-bar d-flex align-items-center gap-2 px-3 py-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-transparent border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0 table-search" placeholder="<?= Lang::get('Search flats...') ?>" data-table="flats-table">
            </div>
            <button class="btn btn-sm btn-outline-secondary toggle-col-filters" data-table="flats-table">📂 <?= Lang::get('Columns') ?></button>
            <select class="form-select form-select-sm" style="width:auto" data-filter-col="6" data-table="flats-table">
                <option value="">🚩 <?= Lang::get('All Status') ?></option>
                <option value="vacant">🏚️ <?= Lang::get('Vacant') ?></option>
                <option value="occupied">👥 <?= Lang::get('Occupied') ?></option>
                <option value="maintenance">🔧 <?= Lang::get('Maintenance') ?></option>
            </select>
        </div>
        <div class="col-filter-row d-none px-3 py-2 bg-light" id="col-filters-flats-table">
            <div class="row g-2">
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Society...') ?>" data-col="1" data-table="flats-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Block...') ?>" data-col="2" data-table="flats-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Flat #...') ?>" data-col="3" data-table="flats-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Type...') ?>" data-col="4" data-table="flats-table"></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="flats-table">
                <thead class="table-light">
                    <tr><th>#</th><th>🏘️ <?= Lang::get('Society') ?></th><th>🏗️ <?= Lang::get('Block') ?></th><th>#️⃣ <?= Lang::get('Flat') ?></th><th>🏷️ <?= Lang::get('Type') ?></th><th>📐 <?= Lang::get('Area') ?></th><th>🚩 <?= Lang::get('Status') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr>
                </thead>
                <tbody>
                <?php if (count($flats) === 0): ?>
                    <tr class="empty-row"><td colspan="8" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No flats added yet') ?></h6><p><?= Lang::get('Use the form above to add your first flat.') ?></p></td></tr>
                <?php else: ?>
                <?php foreach ($flats as $f): ?>
                    <tr>
                        <td class="text-muted"><?= $f['id'] ?></td>
                        <td><span class="chip"><?= Helpers::escape($f['society']) ?></span></td>
                        <td class="fw-semibold"><?= Helpers::escape($f['block']) ?></td>
                        <td><strong><?= Helpers::escape($f['flat_number']) ?></strong></td>
                        <td><?= Helpers::escape($f['type']) ?></td>
                        <td><?= $f['area_sqft'] ?></td>
                        <td>
                            <?php
                            $statusClass = match ($f['status']) {
                                'occupied'    => 'bg-success',
                                'maintenance' => 'bg-warning text-dark',
                                default       => 'bg-secondary'
                            };
                            $statusIcon = match ($f['status']) {
                                'occupied'    => '👥',
                                'maintenance' => '🔧',
                                default       => '🏚️'
                            };
                            ?>
                            <span class="badge <?= $statusClass ?> bg-opacity-10 text-<?= $f['status'] === 'maintenance' ? 'dark' : ($f['status'] === 'occupied' ? 'success' : 'secondary') ?>"><?= $statusIcon ?> <?= Helpers::escape($f['status']) ?></span>
                        </td>
                        <td class="text-end">
                            <?php if (RBAC::can('flat.edit')): ?>
                            <a href="<?= Helpers::baseUrl('flats/edit/' . $f['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="<?= Lang::get('Edit') ?>">✏️</a>
                            <?php endif; ?>
                            <?php if (RBAC::can('flat.delete')): ?>
                            <a href="<?= Helpers::baseUrl('flats/delete/' . $f['id']) ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>" onclick="return confirm('<?= Lang::get('Delete this flat?') ?>')">🗑️</a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
(function(){
const table=document.getElementById('flats-table'); if(!table)return;
const tbody=table.querySelector('tbody');
const rows=Array.from(tbody.querySelectorAll('tr')).filter(r=>!r.classList.contains('empty-row'));
const searchInput=document.querySelector('.table-search[data-table="flats-table"]');
const colFilters=document.querySelectorAll('.col-filter[data-table="flats-table"]');
const statusFilter=document.querySelector('[data-filter-col="6"][data-table="flats-table"]');
function filter(){
const q=searchInput?.value.toLowerCase().trim()||'';
const cvals={};
colFilters.forEach(f=>{cvals[f.dataset.col]=f.value.toLowerCase().trim();});
const sv=statusFilter?.value.toLowerCase()||'';
let visible=0;
rows.forEach(r=>{
const cells=r.querySelectorAll('td');
let match=true;
if(q && !r.textContent.toLowerCase().includes(q)) match=false;
if(match && sv){const cell=cells[6]?.textContent.toLowerCase().trim()||'';if(cell!==sv) match=false;}
if(match){for(let ci in cvals){if(!cvals[ci]) continue;const cell=cells[parseInt(ci)]?.textContent.toLowerCase().trim()||'';if(!cell.includes(cvals[ci])){match=false;break;}}}
r.style.display=match?'':'none';
if(match) visible++;
});
const empty=tbody.querySelector('.empty-row');
if(empty) empty.style.display=visible?'none':'';
}
searchInput?.addEventListener('input',filter);
statusFilter?.addEventListener('change',filter);
colFilters.forEach(f=>f.addEventListener('input',filter));
document.querySelector('.toggle-col-filters[data-table="flats-table"]')?.addEventListener('click',function(){
document.getElementById('col-filters-flats-table').classList.toggle('d-none');
});
})();
</script>
