<?php
class VisitorController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('visitor.view');
        $societyId = $this->authUser['society_id'];
        $date = $this->input('date');
        $date = $date && preg_match('/^\d{4}-\d{2}-\d{2}$/', $date) ? $date : null;

        $base = "FROM visitors v LEFT JOIN flats f ON f.id=v.flat_id WHERE v.deleted_at IS NULL";
        $params = [];
        if ($societyId) {
            $base .= " AND v.society_id=?";
            $params[] = $societyId;
        }
        if ($date) {
            $base .= " AND DATE(v.entry_time)=?";
            $params[] = $date;
        }

        $visitors = Database::fetchAll(
            "SELECT v.*, f.flat_number,
                    (SELECT r.name FROM residents r WHERE r.flat_id=v.flat_id AND r.deleted_at IS NULL ORDER BY r.id LIMIT 1) AS resident_name
             $base ORDER BY v.entry_time DESC",
            $params
        );

        $stats = [];
        if ($date) {
            $counts = Database::fetchAll(
                "SELECT visitor_type, COUNT(*) c FROM visitors v WHERE v.deleted_at IS NULL AND DATE(v.entry_time)=? " . ($societyId ? "AND v.society_id=$societyId" : '') . " GROUP BY visitor_type",
                [$date]
            );
            $summary = Database::fetch(
                "SELECT COUNT(*) total, SUM(status='inside') inside, SUM(status='exited') exited FROM visitors v WHERE v.deleted_at IS NULL AND DATE(v.entry_time)=? " . ($societyId ? "AND v.society_id=$societyId" : ''),
                [$date]
            );
            $stats = [
                'counts' => array_column($counts, 'c', 'visitor_type'),
                'total' => (int) ($summary['total'] ?? 0),
                'inside' => (int) ($summary['inside'] ?? 0),
                'exited' => (int) ($summary['exited'] ?? 0),
            ];
        }

        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $this->view('visitor/index', [
            'title' => 'Visitors',
            'visitors' => $visitors,
            'flats' => $flats,
            'filterDate' => $date,
            'stats' => $stats,
        ]);
    }

    public function store(): void
    {
        $this->requirePermission('visitor.create');
        $qr = Helpers::generateToken(16);
        $id = Database::insert('visitors', [
            'society_id' => $this->societyId(),
            'name' => $this->input('name'),
            'phone' => $this->input('phone'),
            'purpose' => $this->input('purpose'),
            'flat_id' => $this->input('flat_id') ?: null,
            'visitor_type' => $this->input('visitor_type', 'guest'),
            'qr_code' => $qr,
        ]);
        AuditLog::write('create', 'visitors', $id, 'Visitor entry');
        Helpers::redirect(Helpers::baseUrl('visitors?success=Entry recorded'));
    }

    public function exitVisitor(array $params): void
    {
        $this->requirePermission('visitor.edit');
        Database::update('visitors', ['exit_time' => date('Y-m-d H:i:s'), 'status' => 'exited'], ['id' => $params['id']]);
        Helpers::redirect(Helpers::baseUrl('visitors?success=Exit recorded'));
    }
}
