<div class="page-head">
    <div><h4>👥 <?= Lang::get('Residents') ?></h4><small class="text-muted"><?= Lang::get('Owners and tenants directory') ?></small></div>
</div>

<div class="card">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        👤➕ <span class="fw-semibold"><?= Lang::get('Add Resident') ?></span>
    </div>
    <div class="card-body">
        <?php if (RBAC::can('resident.create')): ?>
        <form method="post" action="<?= Helpers::baseUrl('residents/store') ?>" class="row g-3">
            <input type="hidden" name="csrf_token" value="<?= Helpers::csrfToken() ?>">
            <div class="col-md-3">
                <label class="form-label">👔 <?= Lang::get('Type') ?></label>
                <select name="type" class="form-select" required>
                    <option value="owner">👤 <?= Lang::get('Owner') ?></option>
                    <option value="tenant">🤝 <?= Lang::get('Tenant') ?></option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">👤 <?= Lang::get('Name') ?></label>
                <input name="name" class="form-control" placeholder="<?= Lang::get('Full name') ?>" required>
            </div>
            <div class="col-md-2">
                <label class="form-label">🏠 <?= Lang::get('Flat') ?></label>
                <select name="flat_id" class="form-select" required>
                    <option value=""><?= Lang::get('-- Select --') ?></option>
                    <?php foreach ($flats as $f): ?>
                    <option value="<?= $f['id'] ?>"><?= Helpers::escape($f['flat_number']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">✉️ <?= Lang::get('Email') ?></label>
                <input type="email" name="email" class="form-control" placeholder="email@example.com">
            </div>
            <div class="col-md-3">
                <label class="form-label">📞 <?= Lang::get('Phone') ?></label>
                <input name="phone" class="form-control" placeholder="+91 98765 43210">
            </div>
            <div class="col-md-3">
                <label class="form-label">💼 <?= Lang::get('Occupation') ?></label>
                <input name="occupation" class="form-control" placeholder="<?= Lang::get('e.g. Engineer') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">📱 <?= Lang::get('Emergency Contact') ?></label>
                <input name="emergency_contact_name" class="form-control" placeholder="<?= Lang::get('Name') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">📞 <?= Lang::get('Emergency Phone') ?></label>
                <input name="emergency_contact_phone" class="form-control" placeholder="<?= Lang::get('Phone') ?>">
            </div>
            <div class="col-md-12 d-flex justify-content-end">
                <button class="btn btn-primary px-4">➕ <?= Lang::get('Add Resident') ?></button>
            </div>
        </form>
        <?php else: ?>
        <p class="text-muted mb-0">🔒 <?= Lang::get("You don't have permission to add residents.") ?></p>
        <?php endif; ?>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header bg-gradient-primary text-white d-flex align-items-center gap-2 py-3">
        📋 <span class="fw-semibold"><?= Lang::get('All Residents') ?></span>
        <span class="badge bg-white text-primary rounded-pill ms-auto"><?= count($residents) ?> <?= Lang::get('total') ?></span>
    </div>
    <div class="card-body p-0">
        <div class="table-filter-bar d-flex align-items-center gap-2 px-3 py-2">
            <div class="input-group" style="max-width:260px">
                <span class="input-group-text bg-transparent border-end-0">🔍</span>
                <input type="text" class="form-control border-start-0 table-search" placeholder="<?= Lang::get('Search residents...') ?>" data-table="residents-table">
            </div>
            <button class="btn btn-sm btn-outline-secondary toggle-col-filters" data-table="residents-table">📂 <?= Lang::get('Columns') ?></button>
            <select class="form-select form-select-sm" style="width:auto" data-filter-col="2" data-table="residents-table">
                <option value="">👔 <?= Lang::get('All Types') ?></option>
                <option value="owner">👤 <?= Lang::get('Owner') ?></option>
                <option value="tenant">🤝 <?= Lang::get('Tenant') ?></option>
            </select>
        </div>
        <div class="col-filter-row d-none px-3 py-2 bg-light" id="col-filters-residents-table">
            <div class="row g-2">
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Name...') ?>" data-col="1" data-table="residents-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Flat...') ?>" data-col="3" data-table="residents-table"></div>
                <div class="col"><input type="text" class="form-control form-control-sm col-filter" placeholder="<?= Lang::get('Search Phone...') ?>" data-col="4" data-table="residents-table"></div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="residents-table">
                <thead class="table-light">
                    <tr><th>#</th><th>👤 <?= Lang::get('Name') ?></th><th>👔 <?= Lang::get('Type') ?></th><th>🏠 <?= Lang::get('Flat') ?></th><th>📞 <?= Lang::get('Phone') ?></th><th>📱 <?= Lang::get('Emergency') ?></th><th class="text-end">⚡ <?= Lang::get('Action') ?></th></tr>
                </thead>
                <tbody>
                <?php if (count($residents) === 0): ?>
                    <tr class="empty-row"><td colspan="7" class="text-center py-5 text-muted"><span class="empty-icon">📭</span><h6><?= Lang::get('No residents registered yet') ?></h6><p><?= Lang::get('Use the form above to add your first resident.') ?></p></td></tr>
                <?php else: ?>
                <?php foreach ($residents as $r): ?>
                    <tr>
                        <td class="text-muted"><?= $r['id'] ?></td>
                        <td class="fw-semibold"><?= Helpers::escape($r['name']) ?></td>
                        <td>
                            <?php if ($r['type'] === 'owner'): ?>
                            <span class="badge bg-primary bg-opacity-10 text-primary">👤 <?= Lang::get('Owner') ?></span>
                            <?php else: ?>
                            <span class="badge bg-info bg-opacity-10 text-info">🤝 <?= Lang::get('Tenant') ?></span>
                            <?php endif; ?>
                        </td>
                        <td><?= Helpers::escape($r['flat_number'] ?? '-') ?></td>
                        <td><?= Helpers::escape($r['phone'] ?? '-') ?></td>
                        <td><?= Helpers::escape($r['emergency_contact_name'] ?? '-') ?><?= $r['emergency_contact_phone'] ? ' ('.Helpers::escape($r['emergency_contact_phone']).')' : '' ?></td>
                        <td class="text-end">
                            <?php if (RBAC::can('resident.edit')): ?>
                            <a href="<?= Helpers::baseUrl('residents/edit/' . $r['id']) ?>" class="btn btn-sm btn-outline-primary me-1" title="<?= Lang::get('Edit') ?>">✏️</a>
                            <?php endif; ?>
                            <?php if (RBAC::can('resident.delete')): ?>
                            <a href="<?= Helpers::baseUrl('residents/delete/' . $r['id']) ?>" class="btn btn-sm btn-outline-danger" title="<?= Lang::get('Delete') ?>" onclick="return confirm('<?= Lang::get('Delete this resident?') ?>')">🗑️</a>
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
const table=document.getElementById('residents-table'); if(!table)return;
const tbody=table.querySelector('tbody');
const rows=Array.from(tbody.querySelectorAll('tr')).filter(r=>!r.classList.contains('empty-row'));
const searchInput=document.querySelector('.table-search[data-table="residents-table"]');
const colFilters=document.querySelectorAll('.col-filter[data-table="residents-table"]');
const typeFilter=document.querySelector('[data-filter-col="2"][data-table="residents-table"]');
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
if(match && tv){const cell=cells[2]?.textContent.toLowerCase().trim()||'';if(cell!==tv) match=false;}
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
document.querySelector('.toggle-col-filters[data-table="residents-table"]')?.addEventListener('click',function(){
document.getElementById('col-filters-residents-table').classList.toggle('d-none');
});
})();
</script>
