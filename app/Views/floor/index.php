<div class="page-head">
    <div><h4>📐 <?= Lang::get('Floors') ?></h4><small class="text-muted"><?= Lang::get('Manage floors across blocks') ?></small></div>
</div>

<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Add New Floor') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('block.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('floors/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-4">
                <label class="form-label">🏗️ <?= Lang::get('Block') ?></label>
                <select name="block_id" class="form-select" required>
                    <option value="">-- <?= Lang::get('Select Block') ?> --</option>
                    <?php foreach ($blocks as $b): ?><option value="<?= $b['id'] ?>"><?= Helpers::escape($b['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">#️⃣ <?= Lang::get('Floor Number') ?></label>
                <input type="number" name="floor_number" class="form-control" placeholder="<?= Lang::get('e.g. 1, 2, 3') ?>" min="1" required>
            </div>
            <div class="col-md-3">
                <label class="form-label">🏷️ <?= Lang::get('Name') ?> <small class="text-muted">(<?= Lang::get('optional') ?>)</small></label>
                <input name="name" class="form-control" placeholder="<?= Lang::get('e.g. Ground, Basement') ?>">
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
        📋 <span class="fw-semibold"><?= Lang::get('All Floors') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto"><?= count($floors) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-filter-bar d-flex align-items-center gap-2 px-3 py-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-transparent border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0 table-search" placeholder="<?= Lang::get('Search floors...') ?>" data-table="floors-table">
            </div>
            <button class="btn btn-sm btn-outline-secondary toggle-col-filters" data-table="floors-table">📂 <?= Lang::get('Columns') ?></button>
        </div>
        <div class="col-filter-row d-none px-3 py-2 border-bottom bg-light" id="col-filters-floors-table">
            <div class="row g-2">
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Society...') ?>" data-col="1" data-table="floors-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Block...') ?>" data-col="2" data-table="floors-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Floor #...') ?>" data-col="3" data-table="floors-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Name...') ?>" data-col="4" data-table="floors-table"></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="floors-table">
                <thead class="table-light">
                    <tr><th>#</th><th>🏘️ <?= Lang::get('Society') ?></th><th>🏗️ <?= Lang::get('Block') ?></th><th>#️⃣ <?= Lang::get('Floor No') ?></th><th>🏷️ <?= Lang::get('Name') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr>
                </thead>
                <tbody>
                <?php if (count($floors) === 0): ?>
                    <tr class="empty-row"><td colspan="6" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No floors added yet') ?></h6><p><?= Lang::get('Use the form above to add your first floor.') ?></p></td></tr>
                <?php else: ?>
                <?php foreach ($floors as $f): ?>
                    <tr>
                        <td class="text-muted"><?= $f['id'] ?></td>
                        <td><span class="chip"><?= Helpers::escape($f['society']) ?></span></td>
                        <td class="fw-semibold"><?= Helpers::escape($f['block']) ?></td>
                        <td><span class="badge bg-secondary bg-opacity-10 text-secondary"><?= (int) $f['floor_number'] ?></span></td>
                        <td><?= $f['name'] ? Helpers::escape($f['name']) : '<span class="text-muted fst-italic">—</span>' ?></td>
                        <td class="text-end">
                            <?php if (RBAC::can('block.edit')): ?>
                            <a href="<?= Helpers::baseUrl('floors/edit/' . $f['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="<?= Lang::get('Edit') ?>">✏️</a>
                            <?php endif; ?>
                            <?php if (RBAC::can('block.delete')): ?>
                            <a href="<?= Helpers::baseUrl('floors/delete/' . $f['id']) ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>" onclick="return confirm('<?= Lang::get('Delete this floor?') ?>')">🗑️</a>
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
const table=document.getElementById('floors-table'); if(!table)return;
const tbody=table.querySelector('tbody');
const rows=Array.from(tbody.querySelectorAll('tr')).filter(r=>!r.classList.contains('empty-row'));
const searchInput=document.querySelector('.table-search[data-table="floors-table"]');
const colFilters=document.querySelectorAll('.col-filter[data-table="floors-table"]');
function filter(){
const q=searchInput?.value.toLowerCase().trim()||'';
const cvals={};
colFilters.forEach(f=>{cvals[f.dataset.col]=f.value.toLowerCase().trim();});
let visible=0;
rows.forEach(r=>{
const cells=r.querySelectorAll('td');
let match=true;
if(q && !r.textContent.toLowerCase().includes(q)) match=false;
if(match){for(let ci in cvals){if(!cvals[ci]) continue;const cell=cells[parseInt(ci)]?.textContent.toLowerCase().trim()||'';if(!cell.includes(cvals[ci])){match=false;break;}}}
r.style.display=match?'':'none';
if(match) visible++;
});
const empty=tbody.querySelector('.empty-row');
if(empty) empty.style.display=visible?'none':'';
}
searchInput?.addEventListener('input',filter);
colFilters.forEach(f=>f.addEventListener('input',filter));
document.querySelector('.toggle-col-filters[data-table="floors-table"]')?.addEventListener('click',function(){
document.getElementById('col-filters-floors-table').classList.toggle('d-none');
});
})();
</script>
