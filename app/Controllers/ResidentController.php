<?php
class ResidentController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('resident.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE r.society_id=$societyId AND r.deleted_at IS NULL" : "WHERE r.deleted_at IS NULL";
        $residents = Database::fetchAll("SELECT r.*, f.flat_number FROM residents r LEFT JOIN flats f ON f.id=r.flat_id $where ORDER BY r.id DESC");

        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $this->view('resident/index', ['title' => 'Residents', 'residents' => $residents, 'flats' => $flats]);
    }

    public function store(): void
    {
        $this->requirePermission('resident.create');
        $id = Database::insert('residents', [
            'society_id' => $this->societyId(),
            'flat_id' => $this->input('flat_id') ?: null,
            'type' => $this->input('type', 'owner'),
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'occupation' => $this->input('occupation'),
            'move_in_date' => $this->input('move_in_date') ?: null,
            'emergency_contact_name' => $this->input('emergency_contact_name'),
            'emergency_contact_phone' => $this->input('emergency_contact_phone'),
        ]);
        AuditLog::write('create', 'residents', $id, 'Resident added');
        Helpers::redirect(Helpers::baseUrl('residents?success=Added'));
    }

    public function edit(array $params): void
    {
        $this->requirePermission('resident.edit');
        $resident = Database::fetch("SELECT r.*, f.flat_number, f.id flat_id FROM residents r JOIN flats f ON f.id=r.flat_id WHERE r.id=?", [$params['id']]);
        if (!$resident) { http_response_code(404); echo "Resident not found."; return; }
        $flats = Database::fetchAll("SELECT id,flat_number FROM flats WHERE deleted_at IS NULL");
        $this->view('resident/edit', ['title' => 'Edit Resident', 'resident' => $resident, 'flats' => $flats]);
    }

    public function update(array $params): void
    {
        $this->requirePermission('resident.edit');
        Database::update('residents', [
            'type' => $this->input('type'),
            'name' => $this->input('name'),
            'flat_id' => $this->input('flat_id'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'occupation' => $this->input('occupation'),
            'emergency_contact_name' => $this->input('emergency_contact_name'),
            'emergency_contact_phone' => $this->input('emergency_contact_phone'),
        ], ['id' => $params['id']]);
        AuditLog::write('update', 'residents', $params['id'], 'Resident updated');
        Helpers::redirect(Helpers::baseUrl('residents?success=Updated'));
    }

    public function delete(array $params): void
    {
        $this->requirePermission('resident.delete');
        Database::softDelete('residents', ['id' => $params['id']]);
        AuditLog::write('delete', 'residents', $params['id'], 'Resident deleted');
        Helpers::redirect(Helpers::baseUrl('residents?success=Deleted'));
    }
}
