<?php
class FinanceController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('finance.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE society_id=$societyId" : '';
        $bills = Database::fetchAll("SELECT b.*, f.flat_number FROM maintenance_bills b JOIN flats f ON f.id=b.flat_id $where ORDER BY b.created_at DESC LIMIT 100");
        $payments = Database::fetchAll("SELECT p.*, f.flat_number FROM payments p LEFT JOIN flats f ON f.id=(SELECT flat_id FROM maintenance_bills WHERE id=p.bill_id) $where ORDER BY p.paid_at DESC LIMIT 50");
        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $this->view('finance/index', ['title' => 'Finance', 'bills' => $bills, 'payments' => $payments, 'flats' => $flats]);
    }

    public function generateBills(): void
    {
        $this->requirePermission('bill.generate');
        $societyId = $this->societyId();
        $month = $this->input('billing_month', date('Y-m'));
        $amount = (float) $this->input('amount', 0);
        $due = $this->input('due_date') ?: date('Y-m-d', strtotime('+15 days'));
        $flatSql = "SELECT id, society_id FROM flats WHERE deleted_at IS NULL";
        $params = [];
        if ($societyId) {
            $flatSql .= " AND society_id=?";
            $params = [$societyId];
        }
        $flats = Database::fetchAll($flatSql, $params);
        $count = 0;
        foreach ($flats as $flat) {
            $exists = Database::fetch("SELECT 1 FROM maintenance_bills WHERE flat_id=? AND billing_month=?", [$flat['id'], $month]);
            if (!$exists) {
                Database::insert('maintenance_bills', [
                    'society_id' => $flat['society_id'] ?? $societyId,
                    'flat_id' => $flat['id'],
                    'billing_month' => $month,
                    'amount' => $amount,
                    'due_date' => $due,
                    'status' => 'pending',
                ]);
                $count++;
            }
        }
        AuditLog::write('generate', 'maintenance_bills', null, "$count bills generated for $month");
        Helpers::redirect(Helpers::baseUrl('finance?success=' . $count . ' bills generated'));
    }

    public function recordPayment(): void
    {
        $this->requirePermission('payment.record');
        $billId = $this->input('bill_id');
        $bill = Database::fetch("SELECT * FROM maintenance_bills WHERE id=?", [$billId]);
        $amount = (float) $this->input('amount', $bill['amount'] ?? 0);
        $total = $bill['amount'] + $bill['late_fee'];
        Database::insert('payments', [
            'society_id' => $bill['society_id'],
            'bill_id' => $billId,
            'resident_id' => null,
            'amount' => $amount,
            'method' => $this->input('method', 'cash'),
            'transaction_ref' => $this->input('transaction_ref'),
            'receipt_no' => 'RCPT-' . time(),
        ]);
        $paid = Database::fetch("SELECT COALESCE(SUM(amount),0) s FROM payments WHERE bill_id=?", [$billId])['s'];
        $status = $paid >= $total ? 'paid' : 'partial';
        Database::update('maintenance_bills', ['status' => $status], ['id' => $billId]);
        AuditLog::write('payment', 'payments', $billId, "Payment of $amount recorded");
        Helpers::redirect(Helpers::baseUrl('finance?success=Payment recorded'));
    }

    public function paymentReceipt(array $params): void
    {
        $this->requirePermission('finance.view');
        $id = (int) ($params['id'] ?? 0);
        $payment = Database::fetch(
            "SELECT p.*, b.billing_month, b.amount AS bill_amount, b.late_fee, b.due_date,
                    f.flat_number, s.name AS society_name,
                    (SELECT r.name FROM residents r WHERE r.flat_id = f.id AND r.deleted_at IS NULL ORDER BY r.id LIMIT 1) AS resident_name
             FROM payments p
             LEFT JOIN maintenance_bills b ON b.id = p.bill_id
             LEFT JOIN flats f ON f.id = b.flat_id
             LEFT JOIN societies s ON s.id = p.society_id
             WHERE p.id = ?",
            [$id]
        );
        if (!$payment) {
            http_response_code(404);
            echo 'Receipt not found.';
            return;
        }
        $societyId = $this->authUser['society_id'];
        if ($societyId && (int) $payment['society_id'] !== $societyId) {
            http_response_code(403);
            $this->view('errors/403');
            return;
        }
        $this->view('finance/receipt', ['raw' => true, 'title' => 'Payment Receipt', 'p' => $payment]);
    }
}
