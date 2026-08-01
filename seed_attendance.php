<?php
require_once __DIR__ . '/config/db.php';

$days = 5;
$statuses = ['present', 'present', 'present', 'late', 'absent', 'leave'];

$empStmt = $pdo->query('SELECT id FROM employees WHERE status = \'active\'');
$employeeIds = $empStmt->fetchAll(PDO::FETCH_COLUMN);

$total = count($employeeIds);
echo "Active employees found: $total\n";

if ($total === 0) {
    echo "No active employees. Exiting.\n";
    exit;
}

$inserted = 0;
$skipped = 0;

for ($i = $days - 1; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $weekday = date('N', strtotime($date)); // 6=Sat, 7=Sun
    foreach ($employeeIds as $empId) {
        // Weekend -> mostly weekend/leave
        if ($weekday >= 6) {
            $status = (rand(0, 2) === 0) ? 'present' : 'weekend';
        } else {
            $status = $statuses[array_rand($statuses)];
        }

        if ($status === 'present' || $status === 'late') {
            $inH = rand(8, 10);
            $inM = rand(0, 59);
            $outH = rand(17, 19);
            $outM = rand(0, 59);
            $clockIn = sprintf('%02d:%02d:00', $inH, $inM);
            $clockOut = sprintf('%02d:%02d:00', $outH, $outM);
            $overtime = (rand(0, 4) === 0) ? rand(1, 2) + (rand(0, 9) / 10) : 0.00;
        } else {
            $clockIn = null;
            $clockOut = null;
            $overtime = 0.00;
        }

        $sql = 'INSERT IGNORE INTO attendance (employee_id, date, clock_in, clock_out, status, overtime)
                VALUES (?, ?, ?, ?, ?, ?)';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$empId, $date, $clockIn, $clockOut, $status, $overtime]);
        if ($stmt->rowCount() > 0) {
            $inserted++;
        } else {
            $skipped++;
        }
    }
}

echo "Inserted: $inserted, Skipped (duplicates): $skipped\n";
echo "Done.\n";
