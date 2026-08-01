<?php
class SocietyController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('society.view');
        $societies = Database::fetchAll("SELECT * FROM societies WHERE deleted_at IS NULL ORDER BY id DESC");
        $this->view('society/index', ['title' => 'Societies', 'societies' => $societies]);
    }

    public function create(): void
    {
        $this->requirePermission('society.create');
        $this->view('society/form', ['title' => 'New Society', 'society' => null]);
    }

    public function store(): void
    {
        $this->requirePermission('society.create');
        $data = [
            'name' => $this->input('name'),
            'address' => $this->input('address'),
            'city' => $this->input('city'),
            'state' => $this->input('state'),
            'pincode' => $this->input('pincode'),
            'contact_email' => $this->input('contact_email'),
            'contact_phone' => $this->input('contact_phone'),
            'registration_no' => $this->input('registration_no'),
        ];
        $id = Database::insert('societies', $data);
        AuditLog::write('create', 'societies', $id, 'Society created');
        Helpers::redirect(Helpers::baseUrl('societies?success=Society created'));
    }

    public function edit(array $params): void
    {
        $this->requirePermission('society.edit');
        $society = Database::fetch("SELECT * FROM societies WHERE id = ?", [$params['id']]);
        $this->view('society/form', ['title' => 'Edit Society', 'society' => $society]);
    }

    public function update(): void
    {
        $this->requirePermission('society.edit');
        $id = $this->input('id');
        $data = [
            'name' => $this->input('name'),
            'address' => $this->input('address'),
            'city' => $this->input('city'),
            'state' => $this->input('state'),
            'pincode' => $this->input('pincode'),
            'contact_email' => $this->input('contact_email'),
            'contact_phone' => $this->input('contact_phone'),
            'registration_no' => $this->input('registration_no'),
        ];
        Database::update('societies', $data, ['id' => $id]);
        AuditLog::write('update', 'societies', $id, 'Society updated');
        Helpers::redirect(Helpers::baseUrl('societies?success=Updated'));
    }

    public function delete(array $params): void
    {
        $this->requirePermission('society.delete');
        Database::softDelete('societies', ['id' => $params['id']]);
        AuditLog::write('delete', 'societies', $params['id'], 'Society deleted');
        Helpers::redirect(Helpers::baseUrl('societies?success=Deleted'));
    }
}
