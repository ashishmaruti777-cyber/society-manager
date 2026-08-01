<?php
class NoticeController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('notice.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE society_id=$societyId" : '';
        $notices = Database::fetchAll("SELECT * FROM notices WHERE deleted_at IS NULL $where ORDER BY published_at DESC");
        $this->view('notice/index', ['title' => 'Notices', 'notices' => $notices]);
    }

    public function store(): void
    {
        $this->requirePermission('notice.create');
        Database::insert('notices', [
            'society_id' => $this->societyId(),
            'title' => $this->input('title'),
            'body' => $this->input('body'),
            'type' => $this->input('type', 'notice'),
            'published_at' => date('Y-m-d H:i:s'),
            'created_by' => Auth::id(),
        ]);
        AuditLog::write('create', 'notices', null, 'Notice published');
        Helpers::redirect(Helpers::baseUrl('notices?success=Published'));
    }
}
