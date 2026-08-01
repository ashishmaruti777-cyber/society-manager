<?php
class BlockController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('block.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE b.society_id=$societyId AND b.deleted_at IS NULL" : "WHERE b.deleted_at IS NULL";
        $blocks = Database::fetchAll("SELECT b.*, s.name society FROM blocks b JOIN societies s ON s.id=b.society_id $where ORDER BY b.id DESC");
        $societies = Database::fetchAll("SELECT id,name FROM societies WHERE deleted_at IS NULL");
        $this->view('block/index', ['title' => 'Blocks & Towers', 'blocks' => $blocks, 'societies' => $societies]);
    }

    public function store(): void
    {
        $this->requirePermission('block.create');
        $id = Database::insert('blocks', [
            'society_id' => $this->input('society_id'),
            'name' => $this->input('name'),
            'type' => $this->input('type', 'block'),
            'total_floors' => (int) $this->input('total_floors', 0),
        ]);
        AuditLog::write('create', 'blocks', $id, 'Block created');
        Helpers::redirect(Helpers::baseUrl('blocks?success=Created'));
    }

    public function delete(array $params): void
    {
        $this->requirePermission('block.delete');
        Database::softDelete('blocks', ['id' => $params['id']]);
        Helpers::redirect(Helpers::baseUrl('blocks?success=Deleted'));
    }

    public function edit(array $params): void
    {
        $this->requirePermission('block.edit');
        $block = Database::fetch("SELECT b.*, s.name society FROM blocks b JOIN societies s ON s.id=b.society_id WHERE b.id=?", [$params['id']]);
        if (!$block) { http_response_code(404); echo "Block not found."; return; }
        $societies = Database::fetchAll("SELECT id,name FROM societies WHERE deleted_at IS NULL");
        $this->view('block/edit', ['title' => 'Edit Block', 'block' => $block, 'societies' => $societies]);
    }

    public function update(array $params): void
    {
        $this->requirePermission('block.edit');
        Database::update('blocks', [
            'society_id' => $this->input('society_id'),
            'name' => $this->input('name'),
            'type' => $this->input('type', 'block'),
            'total_floors' => (int) $this->input('total_floors', 0),
        ], ['id' => $params['id']]);
        AuditLog::write('update', 'blocks', $params['id'], 'Block updated');
        Helpers::redirect(Helpers::baseUrl('blocks?success=Updated'));
    }
}
