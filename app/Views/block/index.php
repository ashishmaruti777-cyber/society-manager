<div class="page-head">
    <div><h4>🏗️ <?= Lang::get('Blocks & Towers') ?></h4><small class="text-muted"><?= Lang::get('Manage society blocks, towers and floor counts') ?></small></div>
</div>

<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        ➕ <span class="fw-semibold"><?= Lang::get('Add New Block / Tower') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('block.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('blocks/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3">
                <label class="form-label">🏘️ <?= Lang::get('Society') ?></label>
                <select name="society_id" class="form-select" required>
                    <?php foreach ($societies as $s): ?><option value="<?= $s['id'] ?>"><?= Helpers::escape($s['name']) ?></option><?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">🏷️ <?= Lang::get('Name') ?></label>
                <input name="name" class="form-control" placeholder="<?= Lang::get('e.g. A, B, Alpha') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">📐 <?= Lang::get('Type') ?></label>
                <select name="type" class="form-select">
                    <option value="block">🏗️ <?= Lang::get('Block') ?></option>
                    <option value="tower">🏢 <?= Lang::get('Tower') ?></option>
                </select>
            </div>
            <div class="col-md-2">
                <label class="form-label">📚 <?= Lang::get('Floors') ?></label>
                <input type="number" name="total_floors" class="form-control" value="0" min="0">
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
        📋 <span class="fw-semibold"><?= Lang::get('All Blocks / Towers') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto"><?= count($blocks) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-filter-bar d-flex align-items-center gap-2 px-3 py-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-transparent border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0 table-search" placeholder="<?= Lang::get('Search blocks...') ?>" data-table="blocks-table">
            </div>
            <button class="btn btn-sm btn-outline-secondary toggle-col-filters" data-table="blocks-table">📂 <?= Lang::get('Columns') ?></button>
            <select class="form-select form-select-sm" style="width:auto" data-filter-col="3" data-table="blocks-table">
                <option value="">🏷️ <?= Lang::get('All Types') ?></option>
                <option value="block">🏗️ <?= Lang::get('Block') ?></option>
                <option value="tower">🏢 <?= Lang::get('Tower') ?></option>
            </select>
        </div>
        <div class="col-filter-row d-none px-3 py-2 border-bottom bg-light" id="col-filters-blocks-table">
            <div class="row g-2">
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Society...') ?>" data-col="1" data-table="blocks-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Name...') ?>" data-col="2" data-table="blocks-table"></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="blocks-table">
                <thead class="table-light">
                    <tr><th>#</th><th>🏘️ <?= Lang::get('Society') ?></th><th>🏷️ <?= Lang::get('Name') ?></th><th>📐 <?= Lang::get('Type') ?></th><th>📚 <?= Lang::get('Floors') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr>
                </thead>
                <tbody>
                <?php if (count($blocks) === 0): ?>
                    <tr class="empty-row"><td colspan="6" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No blocks added yet') ?></h6><p><?= Lang::get('Use the form above to add your first block.') ?></p></td></tr>
                <?php else: ?>
                <?php foreach ($blocks as $b): ?>
                    <tr>
                        <td class="text-muted"><?= $b['id'] ?></td>
                        <td><span class="chip"><?= Helpers::escape($b['society']) ?></span></td>
                        <td class="fw-semibold"><?= Helpers::escape($b['name']) ?></td>
                        <td><span class="badge bg-info bg-opacity-10 text-info"><?= Helpers::escape($b['type']) ?></span></td>
                        <td><?= $b['total_floors'] ?></td>
                        <td class="text-end">
                            <?php if (RBAC::can('block.edit')): ?>
                            <a href="<?= Helpers::baseUrl('blocks/edit/' . $b['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="<?= Lang::get('Edit') ?>">✏️</a>
                            <?php endif; ?>
                            <?php if (RBAC::can('block.delete')): ?>
                            <a href="<?= Helpers::baseUrl('blocks/delete/' . $b['id']) ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>" onclick="return confirm('<?= Lang::get('Delete this block?') ?>')">🗑️</a>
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
const table=document.getElementById('blocks-table'); if(!table)return;
const tbody=table.querySelector('tbody');
const rows=Array.from(tbody.querySelectorAll('tr')).filter(r=>!r.classList.contains('empty-row'));
const searchInput=document.querySelector('.table-search[data-table="blocks-table"]');
const colFilters=document.querySelectorAll('.col-filter[data-table="blocks-table"]');
const typeFilter=document.querySelector('[data-filter-col="3"][data-table="blocks-table"]');
function filter(){
const q=searchInput?.value.toLowerCase().trim()||'';
const cvals={};
colFilters.forEach(f=>{cvals[f.dataset.col]=f.value.toLowerCase().trim();});
const tv=typeFilter?.value.toLowerCase()||'';
let visible=0;
rows.forEach(r=>{
const cells=r.querySelectorAll('td');
let match=true;
if(q && !r.textContent.toLowerCase().includes(q)) match=false;
if(match && tv){const cell=cells[3]?.textContent.toLowerCase().trim()||'';if(cell!==tv) match=false;}
if(match){for(let ci in cvals){if(!cvals[ci]) continue;const cell=cells[parseInt(ci)]?.textContent.toLowerCase().trim()||'';if(!cell.includes(cvals[ci])){match=false;break;}}}
r.style.display=match?'':'none';
if(match) visible++;
});
const empty=tbody.querySelector('.empty-row');
if(empty) empty.style.display=visible?'none':'';
}
searchInput?.addEventListener('input',filter);
typeFilter?.addEventListener('change',filter);
colFilters.forEach(f=>f.addEventListener('input',filter));
document.querySelector('.toggle-col-filters[data-table="blocks-table"]')?.addEventListener('click',function(){
document.getElementById('col-filters-blocks-table').classList.toggle('d-none');
});
})();
</script>
