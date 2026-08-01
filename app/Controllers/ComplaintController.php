<?php
class ComplaintController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('complaint.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE c.society_id=$societyId" : '';
        $complaints = Database::fetchAll("SELECT c.*, f.flat_number FROM complaints c LEFT JOIN flats f ON f.id=c.flat_id $where AND c.deleted_at IS NULL ORDER BY c.created_at DESC");
        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $categories = Database::fetchAll("SELECT id,name FROM complaint_categories WHERE society_id " . ($societyId ? "=$societyId" : "IS NOT NULL") . " ORDER BY name");
        $this->view('complaint/index', ['title' => 'Complaints', 'complaints' => $complaints, 'flats' => $flats, 'categories' => $categories]);
    }

    public function store(): void
    {
        $this->requirePermission('complaint.create');
        $id = Database::insert('complaints', [
            'society_id' => $this->societyId(),
            'flat_id' => $this->input('flat_id') ?: null,
            'category_id' => $this->input('category_id') ?: null,
            'title' => $this->input('title'),
            'description' => $this->input('description'),
            'priority' => $this->input('priority', 'medium'),
            'status' => 'open',
        ]);
        AuditLog::write('create', 'complaints', $id, 'Complaint raised');
        Helpers::redirect(Helpers::baseUrl('complaints?success=Raised'));
    }

    public function update(): void
    {
        $this->requirePermission('complaint.resolve');
        $id = $this->input('id');
        $data = [
            'status' => $this->input('status', 'open'),
            'assigned_to' => $this->input('assigned_to') ?: null,
        ];
        if ($rating = $this->input('rating')) {
            $data['rating'] = (int) $rating;
            $data['feedback'] = $this->input('feedback');
        }
        Database::update('complaints', $data, ['id' => $id]);
        AuditLog::write('update', 'complaints', $id, 'Complaint updated');
        Helpers::redirect(Helpers::baseUrl('complaints?success=Updated'));
    }
}
