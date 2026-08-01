<?php
class StaffController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('staff.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE society_id=$societyId" : '';
        $staff = Database::fetchAll("SELECT * FROM staff WHERE deleted_at IS NULL $where ORDER BY id DESC");
        $this->view('staff/index', ['title' => 'Staff', 'staff' => $staff]);
    }

    public function store(): void
    {
        $this->requirePermission('staff.create');
        $id = Database::insert('staff', [
            'society_id' => $this->societyId(),
            'name' => $this->input('name'),
            'role' => $this->input('role'),
            'phone' => $this->input('phone'),
            'salary' => (float) $this->input('salary', 0),
            'join_date' => $this->input('join_date') ?: null,
        ]);
        AuditLog::write('create', 'staff', $id, 'Staff added');
        Helpers::redirect(Helpers::baseUrl('staff?success=Added'));
    }
}
