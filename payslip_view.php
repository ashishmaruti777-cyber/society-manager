<?php
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/db.php';
require_login();

$month = $_GET['month'] ?? date('Y-m');
$empId = (int)($_GET['employee_id'] ?? 0);
if ($_SESSION['role'] === 'employee') $empId = (int)$_SESSION['emp_id'];
if (!$empId) die('Employee required');

// Payslip row
$stmt = $pdo->prepare("SELECT p.*, e.emp_code, CONCAT(e.first_name,' ',e.last_name) name, e.email, e.joining_date,
                              d.name dept, dg.name desig
                       FROM payroll p JOIN employees e ON e.id=p.employee_id
                       LEFT JOIN departments d ON d.id=e.department_id
                       LEFT JOIN designations dg ON dg.id=e.designation_id
                       WHERE p.employee_id=? AND p.month=?");
$stmt->execute([$empId, $month]);
$slip = $stmt->fetch();
if (!$slip) die('No payslip found for ' . $month);

$settings = $pdo->query('SELECT * FROM settings LIMIT 1')->fetch();
$monthName = date('F Y', strtotime($month . '-01'));

// Company + month for header
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Payslip - <?= e($slip['name']) ?> - <?= $monthName ?></title>
  <style>
    body { font-family: Arial, sans-serif; color: #222; margin: 30px; }
    .doc { max-width: 800px; margin: auto; border: 1px solid #ccc; padding: 24px; }
    h2 { margin: 0; }
    .head { display: flex; justify-content: space-between; border-bottom: 2px solid #4e73df; padding-bottom: 12px; margin-bottom: 16px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
    th { background: #f4f6f9; }
    .net { font-size: 1.2rem; font-weight: bold; color: #1cc88a; }
    .btn { margin-top: 20px; }
    @media print { .btn { display: none; } }
  </style>
</head>
<body>
  <div class="doc">
    <div class="head">
      <div>
        <h2><?= e($settings['company_name'] ?? APP_NAME) ?></h2>
        <div class="small text-muted"><?= e($settings['address'] ?? '') ?></div>
      </div>
      <div style="text-align:right">
        <h4>Payslip</h4>
        <div><?= $monthName ?></div>
      </div>
    </div>

    <table>
      <tr><th>Employee</th><td><?= e($slip['name']) ?> (<?= e($slip['emp_code']) ?>)</td>
          <th>Department</th><td><?= e($slip['dept'] ?? '-') ?></td></tr>
      <tr><th>Designation</th><td><?= e($slip['desig'] ?? '-') ?></td>
          <th>Email</th><td><?= e($slip['email']) ?></td></tr>
    </table>

    <h5 class="mt-4">Earnings & Deductions</h5>
    <table>
      <tr><th>Component</th><th>Amount (₹)</th></tr>
      <tr><td>Basic Salary</td><td><?= number_format($slip['basic'],2) ?></td></tr>
      <tr><td>Allowances</td><td><?= number_format($slip['allowances'],2) ?></td></tr>
      <tr><td>Bonus</td><td><?= number_format($slip['bonus'],2) ?></td></tr>
      <tr><td>Deductions</td><td><?= number_format($slip['deductions'],2) ?></td></tr>
      <tr><td class="net">Net Salary</td><td class="net"><?= number_format($slip['net_salary'],2) ?></td></tr>
    </table>

    <div class="btn text-center">
      <button class="btn btn-primary" onclick="window.print()"><i class="fa fa-print"></i> Print / Save as PDF</button>
    </div>
  </div>
</body>
</html>
