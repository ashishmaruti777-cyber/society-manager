<?php
class ReportController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('report.view');
        $this->view('report/index', ['title' => 'Reports']);
    }

    public function export(array $params): void
    {
        $this->requirePermission('report.export');
        $type = $params['type'];
        $societyId = $this->authUser['society_id'];
        $filename = $type . '_report_' . date('Ymd') . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header("Content-Disposition: attachment; filename=$filename");
        $out = fopen('php://output', 'w');
        $rows = [];
        switch ($type) {
            case 'financial':
                $where = $societyId ? "WHERE society_id=$societyId" : '';
                $rows = Database::fetchAll("SELECT id,billing_month,amount,late_fee,status FROM maintenance_bills $where");
                fputcsv($out, ['ID','Month','Amount','Late Fee','Status']);
                break;
            case 'occupancy':
                $rows = Database::fetchAll("SELECT status,COUNT(*) c FROM flats WHERE deleted_at IS NULL GROUP BY status");
                fputcsv($out, ['Status','Count']);
                break;
            case 'complaint':
                $where = $societyId ? "WHERE society_id=$societyId AND" : 'WHERE';
                $rows = Database::fetchAll("SELECT id,title,priority,status,created_at FROM complaints $where deleted_at IS NULL");
                fputcsv($out, ['ID','Title','Priority','Status','Created']);
                break;
            case 'visitor':
                $where = $societyId ? "WHERE society_id=$societyId AND" : 'WHERE';
                $rows = Database::fetchAll("SELECT id,name,visitor_type,entry_time,exit_time,status FROM visitors $where deleted_at IS NULL");
                fputcsv($out, ['ID','Name','Type','Entry','Exit','Status']);
                break;
            case 'visitor_daily':
                $date = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_GET['date'] ?? '') ? $_GET['date'] : date('Y-m-d');
                $params = [$date];
                $sql = "SELECT v.id, v.name, v.phone, v.visitor_type, f.flat_number,
                               (SELECT r.name FROM residents r WHERE r.flat_id=v.flat_id AND r.deleted_at IS NULL ORDER BY r.id LIMIT 1) AS resident_name,
                               v.purpose, v.entry_time, v.exit_time, v.status
                        FROM visitors v LEFT JOIN flats f ON f.id=v.flat_id
                        WHERE v.deleted_at IS NULL AND DATE(v.entry_time)=?";
                if ($societyId) {
                    $sql .= " AND v.society_id=$societyId";
                }
                $sql .= " ORDER BY v.entry_time";
                $rows = Database::fetchAll($sql, $params);
                $filename = 'visitors_' . $date . '.csv';
                header('Content-Disposition: attachment; filename=' . $filename);
                fputcsv($out, ['ID','Name','Phone','Type','Flat','Resident','Purpose','Entry','Exit','Status']);
                break;
            default:
                fputcsv($out, ['Unsupported']);
        }
        foreach ($rows as $r) {
            fputcsv($out, array_values($r));
        }
        fclose($out);
        exit;
    }
}
