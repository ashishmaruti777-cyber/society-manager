<?php
class DocumentController extends Controller
{
    public function index(): void
    {
        $this->requirePermission('document.view');
        $societyId = $this->authUser['society_id'];
        $where = $societyId ? "WHERE society_id=$societyId" : '';
        $docs = Database::fetchAll("SELECT * FROM documents WHERE deleted_at IS NULL $where ORDER BY created_at DESC");
        $this->view('document/index', ['title' => 'Documents', 'docs' => $docs]);
    }

    public function upload(): void
    {
        $this->requirePermission('document.upload');
        $config = require __DIR__ . '/../Config/config.php';
        $path = '';
        if (!empty($_FILES['file']['name'])) {
            $name = basename($_FILES['file']['name']);
            $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
            if (in_array($ext, $config['upload']['allowed']) && $_FILES['file']['size'] <= $config['upload']['max_size']) {
                $newName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', $name);
                $dest = $config['paths']['uploads'] . '/' . $newName;
                if (!is_dir($config['paths']['uploads'])) mkdir($config['paths']['uploads'], 0755, true);
                move_uploaded_file($_FILES['file']['tmp_name'], $dest);
                $path = 'uploads/' . $newName;
            }
        }
        Database::insert('documents', [
            'society_id' => $this->societyId(),
            'category' => $this->input('category'),
            'title' => $this->input('title'),
            'file_path' => $path,
            'uploaded_by' => Auth::id(),
        ]);
        Helpers::redirect(Helpers::baseUrl('documents?success=Uploaded'));
    }
}
