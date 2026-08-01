<?php
/**
 * Automatic daily backup runner (cron).
 *
 * Cron setup (run daily, e.g. at 02:15):
 *   15 2 * * * php /root/project/backup_cron.php
 *
 * The script reads auto-backup settings from the settings table
 * (auto_backup_enabled, auto_backup_time, auto_backup_max) and creates
 * a backup only when enabled and due for the current day.
 */
require_once __DIR__ . '/app/Config/Database.php';
require_once __DIR__ . '/app/Config/config.php';
require_once __DIR__ . '/app/Helpers/Backup.php';

$enabled = Backup::setting('auto_backup_enabled') === '1';
$time    = Backup::setting('auto_backup_time', '02:00') ?: '02:00';
$lastRun = Backup::setting('auto_backup_last');

$now     = time();
$dueTime = strtotime(date('Y-m-d', $now) . " $time");

// Due only if the scheduled time for today has passed
if ($dueTime > $now) {
    echo '[' . date('Y-m-d H:i:s') . "] Backup not due yet (scheduled at $time).\n";
    exit;
}

// Already ran today?
if ($lastRun && str_starts_with($lastRun, date('Y-m-d'))) {
    echo '[' . date('Y-m-d H:i:s') . "] Backup already ran today at $lastRun.\n";
    exit;
}

if (!$enabled) {
    echo '[' . date('Y-m-d H:i:s') . "] Auto backup is disabled.\n";
    exit;
}

echo '[' . date('Y-m-d H:i:s') . "] Creating daily backup...\n";
$result = Backup::create();

if ($result['success']) {
    Backup::saveSetting('auto_backup_last', date('Y-m-d H:i:s'));
    echo '[' . date('Y-m-d H:i:s') . "] Backup created: " . $result['name'] . " (" . number_format($result['size'] / 1024, 1) . " KB)\n";
} else {
    echo '[' . date('Y-m-d H:i:s') . "] Backup FAILED: " . $result['msg'] . "\n";
    exit(1);
}
