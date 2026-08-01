<div class="d-flex justify-content-between align-items-center mb-3"><h4><?= Lang::get('REST API Documentation') ?></h4>
<a href="<?= Helpers::baseUrl('api/docs') ?>" class="btn btn-outline-secondary btn-sm" target="_blank"><?= Lang::get('Raw JSON') ?></a></div>
<div class="alert alert-info"><?= Lang::get('Authentication: include session cookie or header') ?> <code>X-API-KEY: SOCIETY_API_DEMO_KEY</code></div>
<div class="card"><div class="card-body table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th><?= Lang::get('Method') ?></th><th><?= Lang::get('Endpoint') ?></th><th><?= Lang::get('Description') ?></th></tr></thead>
    <tbody>
    <?php foreach ($endpoints as $e): ?>
        <tr><td><span class="badge bg-<?= $e['method'] === 'GET' ? 'primary' : 'success' ?>"><?= $e['method'] ?></span></td>
        <td><code><?= Helpers::escape($e['path']) ?></code></td><td><?= Helpers::escape($e['desc']) ?></td></tr>
    <?php endforeach; ?>
    </tbody>
</table></div></div>
