<?php
class FlatController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('flat.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE f.society_id=$societyId AND f.deleted_at IS NULL" : "WHERE f.deleted_at IS NULL";
        $flats = Database::fetchAll("SELECT f.*, b.name block, s.name society FROM flats f JOIN blocks b ON b.id=f.block_id JOIN societies s ON s.id=f.society_id $where ORDER BY f.id DESC");
        $blocks = Database::fetchAll("SELECT id,name,society_id FROM blocks WHERE deleted_at IS NULL");
        $societies = Database::fetchAll("SELECT id,name FROM societies WHERE deleted_at IS NULL");
        $this->view('flat/index', ['title' => 'Flats', 'flats' => $flats, 'blocks' => $blocks, 'societies' => $societies]);
    }

    public function store(): void
    {
        $this->requirePermission('flat.create');
        $id = Database::insert('flats', [
            'society_id' => $this->input('society_id'),
            'block_id' => $this->input('block_id'),
            'floor_id' => $this->input('floor_id') ?: null,
            'flat_number' => $this->input('flat_number'),
            'type' => $this->input('type'),
            'area_sqft' => (float) $this->input('area_sqft', 0),
            'status' => $this->input('status', 'vacant'),
        ]);
        AuditLog::write('create', 'flats', $id, 'Flat created');
        Helpers::redirect(Helpers::baseUrl('flats?success=Created'));
    }

    public function delete(array $params): void
    {
        $this->requirePermission('flat.delete');
        Database::softDelete('flats', ['id' => $params['id']]);
        Helpers::redirect(Helpers::baseUrl('flats?success=Deleted'));
    }

    public function edit(array $params): void
    {
        $this->requirePermission('flat.edit');
        $flat = Database::fetch("SELECT f.*, s.name society, b.name block FROM flats f JOIN societies s ON s.id=f.society_id JOIN blocks b ON b.id=f.block_id WHERE f.id=?", [$params['id']]);
        if (!$flat) { http_response_code(404); echo "Flat not found."; return; }
        $societies = Database::fetchAll("SELECT id,name FROM societies WHERE deleted_at IS NULL");
        $blocks = Database::fetchAll("SELECT id,name FROM blocks WHERE deleted_at IS NULL");
        $this->view('flat/edit', ['title' => 'Edit Flat', 'flat' => $flat, 'societies' => $societies, 'blocks' => $blocks]);
    }

    public function update(array $params): void
    {
        $this->requirePermission('flat.edit');
        Database::update('flats', [
            'society_id' => $this->input('society_id'),
            'block_id' => $this->input('block_id'),
            'flat_number' => $this->input('flat_number'),
            'type' => $this->input('type'),
            'area_sqft' => $this->input('area_sqft'),
            'status' => $this->input('status', 'vacant'),
        ], ['id' => $params['id']]);
        AuditLog::write('update', 'flats', $params['id'], 'Flat updated');
        Helpers::redirect(Helpers::baseUrl('flats?success=Updated'));
    }
}
