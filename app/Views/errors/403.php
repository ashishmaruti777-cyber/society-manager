<div class="text-center py-5">
    <div style="font-size:4rem;margin-bottom:.5rem">🚫</div>
    <h3 class="fw-bold">403 — <?= Lang::get('Forbidden') ?></h3>
    <p class="text-muted"><?= Lang::get('You do not have permission to access this page.') ?></p>
    <a href="<?= Helpers::baseUrl('dashboard') ?>" class="btn btn-primary mt-2">🏠 <?= Lang::get('Back to Dashboard') ?></a>
</div>
