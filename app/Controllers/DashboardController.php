<?php
/**
 * Dashboard with summary statistics and charts.
 */
class DashboardController extends Controller
{
    public function index(): void
    {
        $this->requireAuth();
        $societyId = $this->authUser['society_id'];
        $sc = $societyId ? "AND society_id=$societyId" : '';

        $stats = [
            'total_flats'      => (int) Database::fetch("SELECT COUNT(*) c FROM flats WHERE deleted_at IS NULL $sc")['c'],
            'occupied_flats'   => (int) Database::fetch("SELECT COUNT(*) c FROM flats WHERE status='occupied' $sc")['c'],
            'vacant_flats'     => (int) Database::fetch("SELECT COUNT(*) c FROM flats WHERE status='vacant' $sc")['c'],
            'pending_bills'    => (int) Database::fetch("SELECT COUNT(*) c FROM maintenance_bills WHERE status IN ('pending','overdue') $sc")['c'],
            'open_complaints'  => (int) Database::fetch("SELECT COUNT(*) c FROM complaints WHERE status IN ('open','in_progress') $sc")['c'],
            'todays_visitors'  => (int) Database::fetch("SELECT COUNT(*) c FROM visitors WHERE DATE(entry_time)=CURDATE() $sc")['c'],
            'month_income'     => (float) Database::fetch("SELECT COALESCE(SUM(amount),0) s FROM payments WHERE MONTH(paid_at)=MONTH(CURDATE()) $sc")['s'],
            'month_expense'    => (float) Database::fetch("SELECT COALESCE(SUM(amount),0) s FROM expenses WHERE MONTH(expense_date)=MONTH(CURDATE()) $sc")['s'],
            'month_bills_total' => (float) Database::fetch("SELECT COALESCE(SUM(amount),0) s FROM maintenance_bills WHERE MONTH(created_at)=MONTH(CURDATE()) $sc")['s'],
            'month_bills_paid' => (float) Database::fetch("SELECT COALESCE(SUM(amount),0) s FROM maintenance_bills WHERE status='paid' AND MONTH(created_at)=MONTH(CURDATE()) $sc")['s'],
            'residents_count'  => (int) Database::fetch("SELECT COUNT(*) c FROM residents WHERE deleted_at IS NULL $sc")['c'],
            'inside_visitors'  => (int) Database::fetch("SELECT COUNT(*) c FROM visitors WHERE status='inside' $sc")['c'],
        ];
        $stats['occupancy_pct'] = $stats['total_flats'] ? round($stats['occupied_flats'] / $stats['total_flats'] * 100) : 0;
        $stats['net_balance'] = $stats['month_income'] - $stats['month_expense'];
        $stats['collection_pct'] = $stats['month_bills_total'] ? round($stats['month_bills_paid'] / $stats['month_bills_total'] * 100) : 0;

        $societyName = $societyId
            ? (Database::fetch("SELECT name FROM societies WHERE id=?", [$societyId])['name'] ?? '')
            : 'All Societies';

        // Chart data: last 6 months income vs expense
        $chart = Database::fetchAll("
            SELECT DATE_FORMAT(paid_at,'%Y-%m') m, SUM(amount) income
            FROM payments WHERE paid_at >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY m ORDER BY m
        ");
        $expenseChart = Database::fetchAll("
            SELECT DATE_FORMAT(expense_date,'%Y-%m') m, SUM(amount) expense
            FROM expenses WHERE expense_date >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
            GROUP BY m ORDER BY m
        ");
        $months = [];
        for ($i = 5; $i >= 0; $i--) {
            $months[] = date('M', strtotime("-$i months"));
        }
        $incomeData = array_column($chart, 'income', 'm');
        $expenseData = array_column($expenseChart, 'expense', 'm');
        $incomeSeries = $expenseSeries = [];
        foreach ($months as $i => $label) {
            $key = date('Y-m', strtotime("-$i months"));
            $incomeSeries[] = (float) ($incomeData[$key] ?? 0);
            $expenseSeries[] = (float) ($expenseData[$key] ?? 0);
        }

        // Visitor trend: last 7 days
        $visitorTrend = Database::fetchAll(
            "SELECT DATE(entry_time) d, COUNT(*) c FROM visitors WHERE entry_time >= DATE_SUB(CURDATE(), INTERVAL 6 DAY) $sc GROUP BY DATE(entry_time) ORDER BY d"
        );
        $visitorMap = array_column($visitorTrend, 'c', 'd');
        $visitorDays = $visitorSeries = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = date('Y-m-d', strtotime("-$i days"));
            $visitorDays[] = date('D', strtotime("-$i days"));
            $visitorSeries[] = (int) ($visitorMap[$day] ?? 0);
        }

        // Payment method split (this month)
        $methodSplit = Database::fetchAll(
            "SELECT method, COUNT(*) c, SUM(amount) s FROM payments WHERE MONTH(paid_at)=MONTH(CURDATE()) $sc GROUP BY method ORDER BY c DESC"
        );

        $recentVisitors = Database::fetchAll("SELECT v.*, f.flat_number,
                (SELECT r.name FROM residents r WHERE r.flat_id=v.flat_id AND r.deleted_at IS NULL ORDER BY r.id LIMIT 1) AS resident_name
                FROM visitors v LEFT JOIN flats f ON f.id=v.flat_id WHERE v.deleted_at IS NULL ORDER BY v.entry_time DESC LIMIT 8");
        $recentComplaints = Database::fetchAll("SELECT c.*, f.flat_number FROM complaints c LEFT JOIN flats f ON f.id=c.flat_id ORDER BY c.created_at DESC LIMIT 5");

        $this->view('dashboard/index', [
            'title' => 'Dashboard',
            'stats' => $stats,
            'societyName' => $societyName,
            'months' => $months,
            'incomeSeries' => $incomeSeries,
            'expenseSeries' => $expenseSeries,
            'visitorDays' => $visitorDays,
            'visitorSeries' => $visitorSeries,
            'methodSplit' => $methodSplit,
            'recentVisitors' => $recentVisitors,
            'recentComplaints' => $recentComplaints,
        ]);
    }
}
