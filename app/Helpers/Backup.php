<?php
/**
 * Database backup helper: create, list, download, delete, rotate and auto-backup settings.
 */
class Backup
{
    public static function dir(): string
    {
        $config = require __DIR__ . '/../Config/config.php';
        $dir = $config['paths']['storage'] . '/backups';
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
        }
        return $dir;
    }

    public static function create(): array
    {
        $config = require __DIR__ . '/../Config/config.php';
        $dir = self::dir();
        $stamp = date('Ymd_His');
        $sqlFile = $dir . '/society_' . $stamp . '.sql';

        // Try mysqldump first
        $db = $config['db'];
        $cmd = sprintf(
            'mysqldump --user=%s --password=%s --host=%s --port=%d %s > %s 2>/dev/null',
            escapeshellarg($db['user']),
            escapeshellarg($db['pass']),
            escapeshellarg($db['host']),
            $db['port'],
            escapeshellarg($db['name']),
            escapeshellarg($sqlFile)
        );
        system($cmd, $ret);
        $ok = ($ret === 0 && is_file($sqlFile) && filesize($sqlFile) > 0);

        // Fallback: PHP-based dump
        if (!$ok) {
            try {
                $ok = self::phpDump($sqlFile);
            } catch (Throwable $e) {
                $ok = false;
            }
        }

        if (!$ok) {
            @unlink($sqlFile);
            return ['success' => false, 'msg' => 'Database dump failed (mysqldump unavailable?)'];
        }

        // Zip SQL + uploads
        $zipFile = $dir . '/society_' . $stamp . '.zip';
        $zipped = false;
        if (class_exists('ZipArchive')) {
            $zip = new ZipArchive();
            if ($zip->open($zipFile, ZipArchive::CREATE) === true) {
                $zip->addFile($sqlFile, basename($sqlFile));
                $uploads = $config['paths']['uploads'];
                if (is_dir($uploads)) {
                    foreach (glob($uploads . '/*') as $u) {
                        if (is_file($u)) {
                            $zip->addFile($u, 'uploads/' . basename($u));
                        }
                    }
                }
                $zip->close();
                $zipped = true;
            }
        }
        if ($zipped) {
            @unlink($sqlFile);
            $file = $zipFile;
        } else {
            $file = $sqlFile;
        }

        self::rotate((int) self::setting('auto_backup_max', 10));

        return ['success' => true, 'file' => $file, 'name' => basename($file), 'size' => filesize($file)];
    }

    private static function phpDump(string $sqlFile): bool
    {
        $pdo = Database::getConnection();
        $fp = fopen($sqlFile, 'w');
        if (!$fp) {
            return false;
        }
        fwrite($fp, "-- SocietyManager Backup " . date('Y-m-d H:i:s') . "\n\nSET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';\nSET AUTOCOMMIT=0;\nSTART TRANSACTION;\nSET time_zone='+00:00';\n\n");
        $tables = $pdo->query('SHOW TABLES')->fetchAll(PDO::FETCH_COLUMN);
        foreach ($tables as $t) {
            $s = $pdo->prepare("SHOW CREATE TABLE `$t`");
            $s->execute();
            $r = $s->fetch();
            fwrite($fp, "DROP TABLE IF EXISTS `$t`;\n{$r['Create Table']};\n\n");
            $rows = $pdo->query("SELECT * FROM `$t`")->fetchAll(PDO::FETCH_ASSOC);
            if ($rows) {
                $cols = array_map(fn($c) => "`$c`", array_keys($rows[0]));
                fwrite($fp, "INSERT INTO `$t` (" . implode(',', $cols) . ") VALUES\n");
                $vals = [];
                foreach ($rows as $r) {
                    $vals[] = '(' . implode(',', array_map(fn($v) => $v === null ? 'NULL' : $pdo->quote($v), array_values($r))) . ')';
                }
                fwrite($fp, implode(",\n", $vals) . ";\n\n");
            }
        }
        fwrite($fp, "COMMIT;\n");
        fclose($fp);
        return is_file($sqlFile) && filesize($sqlFile) > 0;
    }

    public static function list(): array
    {
        $dir = self::dir();
        $files = array_merge(glob($dir . '/*.zip') ?: [], glob($dir . '/*.sql') ?: []);
        $out = [];
        foreach ($files as $f) {
            $out[] = [
                'name' => basename($f),
                'path' => $f,
                'size' => filesize($f),
                'date' => date('Y-m-d H:i:s', filemtime($f)),
            ];
        }
        usort($out, fn($a, $b) => strcmp($b['name'], $a['name']));
        return $out;
    }

    public static function delete(string $name): bool
    {
        $name = basename($name);
        if (!preg_match('/^society_[0-9]{8}_[0-9]{6}\.(zip|sql)$/', $name)) {
            return false;
        }
        $file = self::dir() . '/' . $name;
        return is_file($file) && @unlink($file);
    }

    public static function rotate(int $max): void
    {
        $max = max(1, $max);
        $files = self::list();
        foreach (array_slice($files, $max) as $old) {
            @unlink($old['path']);
        }
    }

    public static function setting(string $key, $default = null)
    {
        $row = Database::fetch("SELECT value FROM settings WHERE society_id IS NULL AND `key` = ?", [$key]);
        return $row ? $row['value'] : $default;
    }

    public static function saveSetting(string $key, ?string $value): void
    {
        $exists = Database::fetch("SELECT 1 FROM settings WHERE society_id IS NULL AND `key` = ?", [$key]);
        if ($exists) {
            Database::update('settings', ['value' => $value], ['society_id' => null, 'key' => $key]);
        } else {
            Database::insert('settings', ['society_id' => null, 'key' => $key, 'value' => $value]);
        }
    }
}
