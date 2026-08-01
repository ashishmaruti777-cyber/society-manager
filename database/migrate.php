<?php
/**
 * Migration runner. Executes all files in database/migrations in order.
 */
require_once __DIR__ . '/../app/Config/Database.php';

$migrations = glob(__DIR__ . '/migrations/*.php');
sort($migrations);

foreach ($migrations as $file) {
    echo "Running: " . basename($file) . "\n";
    $migration = require $file;
    if (is_callable($migration)) {
        $migration();
    }
}
echo "All migrations complete.\n";
