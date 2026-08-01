<?php
class BackupController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('backup.view');
        $this->view('backup/index', [
            'title' => 'Daily Backup',
            'backups' => Backup::list(),
            'autoEnabled' => Backup::setting('auto_backup_enabled') === '1',
            'autoTime' => Backup::setting('auto_backup_time', '02:00') ?: '02:00',
            'autoMax' => (int) (Backup::setting('auto_backup_max', 10) ?: 10),
            'lastRun' => Backup::setting('auto_backup_last'),
        ]);
    }

    public function run(): void
    {
        $this->requirePermission('backup.create');
        $result = Backup::create();
        if ($result['success']) {
            AuditLog::write('backup', 'backups', null, 'Backup created: ' . $result['name']);
            Helpers::redirect(Helpers::baseUrl('backup?success=Backup created: ' . $result['name']));
        }
        Helpers::redirect(Helpers::baseUrl('backup?error=' . urlencode($result['msg'])));
    }

    public function saveAuto(): void
    {
        $this->requirePermission('backup.create');
        Backup::saveSetting('auto_backup_enabled', $this->input('auto_backup_enabled') ? '1' : '0');
        Backup::saveSetting('auto_backup_time', $this->input('auto_backup_time') ?: '02:00');
        Backup::saveSetting('auto_backup_max', (string) max(1, (int) $this->input('auto_backup_max', 10)));
        AuditLog::write('update', 'settings', null, 'Auto backup settings updated');
        Helpers::redirect(Helpers::baseUrl('backup?success=Auto backup settings saved'));
    }

    public function download(array $params): void
    {
        $this->requirePermission('backup.download');
        $name = basename($params['file'] ?? '');
        if (!preg_match('/^society_[0-9]{8}_[0-9]{6}\.(zip|sql)$/', $name)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }
        $file = Backup::dir() . '/' . $name;
        if (!is_file($file)) {
            http_response_code(404);
            echo 'File not found.';
            return;
        }
        header('Content-Type: ' . (str_ends_with($name, '.zip') ? 'application/zip' : 'application/sql'));
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($file));
        readfile($file);
        exit;
    }

    public function delete(): void
    {
        $this->requirePermission('backup.delete');
        $name = $this->input('file');
        $ok = Backup::delete($name);
        AuditLog::write('delete', 'backups', null, 'Backup deleted: ' . $name);
        Helpers::redirect(Helpers::baseUrl('backup?' . ($ok ? 'success=Backup deleted' : 'error=Delete failed')));
    }
}
