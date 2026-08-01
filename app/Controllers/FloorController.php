<?php
class FloorController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('block.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE f.society_id=$societyId AND f.deleted_at IS NULL" : "WHERE f.deleted_at IS NULL";
        $floors = Database::fetchAll("SELECT f.*, b.name block, s.name society FROM floors f JOIN blocks b ON b.id=f.block_id JOIN societies s ON s.id=b.society_id $where ORDER BY f.id DESC");
        $blocks = Database::fetchAll("SELECT id,name FROM blocks WHERE deleted_at IS NULL");
        $this->view('floor/index', ['title' => 'Floors', 'floors' => $floors, 'blocks' => $blocks]);
    }

    public function store(): void
    {
        $this->requirePermission('block.create');
        Database::insert('floors', [
            'block_id' => $this->input('block_id'),
            'floor_number' => (int) $this->input('floor_number'),
            'name' => $this->input('name', ''),
        ]);
        Helpers::redirect(Helpers::baseUrl('floors?success=Added'));
    }

    public function delete(array $params): void
    {
        $this->requirePermission('block.delete');
        Database::softDelete('floors', ['id' => $params['id']]);
        Helpers::redirect(Helpers::baseUrl('floors?success=Deleted'));
    }

    public function edit(array $params): void
    {
        $this->requirePermission('block.edit');
        $floor = Database::fetch("SELECT f.*, s.name society, b.name block FROM floors f JOIN blocks b ON b.id=f.block_id JOIN societies s ON s.id=b.society_id WHERE f.id=?", [$params['id']]);
        if (!$floor) { http_response_code(404); echo "Floor not found."; return; }
        $blocks = Database::fetchAll("SELECT id,name FROM blocks WHERE deleted_at IS NULL");
        $this->view('floor/edit', ['title' => 'Edit Floor', 'floor' => $floor, 'blocks' => $blocks]);
    }

    public function update(array $params): void
    {
        $this->requirePermission('block.edit');
        Database::update('floors', [
            'block_id' => $this->input('block_id'),
            'floor_number' => (int) $this->input('floor_number'),
            'name' => $this->input('name'),
        ], ['id' => $params['id']]);
        AuditLog::write('update', 'floors', $params['id'], 'Floor updated');
        Helpers::redirect(Helpers::baseUrl('floors?success=Updated'));
    }
}
