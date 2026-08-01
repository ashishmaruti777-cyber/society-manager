<?php
class UserController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('user.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE u.society_id=$societyId" : '';
        $users = Database::fetchAll("SELECT u.*, r.name role FROM users u JOIN roles r ON r.id=u.role_id $where AND u.deleted_at IS NULL ORDER BY u.id DESC");
        $roles = Database::fetchAll("SELECT id,name FROM roles ORDER BY name");
        $this->view('user/index', ['title' => 'Users & Roles', 'users' => $users, 'roles' => $roles]);
    }

    public function store(): void
    {
        $this->requirePermission('user.create');
        $id = Database::insert('users', [
            'society_id' => $this->societyId(),
            'role_id' => $this->input('role_id'),
            'name' => $this->input('name'),
            'email' => $this->input('email'),
            'phone' => $this->input('phone'),
            'password' => password_hash($this->input('password', 'changeme123'), PASSWORD_BCRYPT, ['cost' => 12]),
            'status' => 'active',
        ]);
        AuditLog::write('create', 'users', $id, 'User created');
        Helpers::redirect(Helpers::baseUrl('users?success=User created'));
    }
}
