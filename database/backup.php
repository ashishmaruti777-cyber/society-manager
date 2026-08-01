<?php
/**
 * Database backup utility. Dumps schema + data to storage/backups and rotates.
 * Run: php database/backup.php
 */
require_once __DIR__ . '/../app/Config/Database.php';
$config = require __DIR__ . '/../app/Config/config.php';

$dir = $config['paths']['storage'] . '/backups';
if (!is_dir($dir)) mkdir($dir, 0755, true);

$db = $config['db'];
$file = $dir . '/society_' . date('Ymd_His') . '.sql';
$cmd = sprintf(
    'mysqldump --user=%s --password=%s --host=%s --port=%d %s > %s',
    escapeshellarg($db['user']),
    escapeshellarg($db['pass']),
    escapeshellarg($db['host']),
    $db['port'],
    escapeshellarg($db['name']),
    escapeshellarg($file)
);
system($cmd, $ret);
if ($ret === 0) {
    if (class_exists('ZipArchive')) {
        $zip = new ZipArchive();
        $zipFile = $dir . '/society_' . date('Ymd_His') . '.zip';
        if ($zip->open($zipFile, ZipArchive::CREATE) === true) {
            $zip->addFile($file, basename($file));
            $uploads = $config['paths']['uploads'];
            if (is_dir($uploads)) {
                foreach (glob($uploads . '/*') as $u) {
                    $zip->addFile($u, 'uploads/' . basename($u));
                }
            }
            $zip->close();
            unlink($file);
            echo "Backup created: $zipFile\n";
        } else {
            echo "Backup created (SQL only): $file\n";
        }
    } else {
        echo "Backup created (SQL only): $file\n";
    }
} else {
    echo "Backup failed.\n";
}
// Keep only last 10 backups
$files = glob($dir . '/*.zip');
usort($files, fn($a, $b) => filemtime($b) - filemtime($a));
foreach (array_slice($files, 10) as $old) {
    unlink($old);
}
