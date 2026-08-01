<?php
/**
 * Base controller with view rendering, JSON responses, and auth helpers.
 */
class Controller
{
    protected array $config;
    protected ?array $authUser = null;

    public function __construct()
    {
        $this->config = require __DIR__ . '/../Config/config.php';
    }

    protected function view(string $name, array $data = []): void
    {
        $viewPath = $this->config['paths']['app'] . "/Views/$name.php";
        if (!file_exists($viewPath)) {
            http_response_code(404);
            echo "View $name not found.";
            return;
        }
        $data['config'] = $this->config;
        $user = Auth::user();
        $data['auth'] = $user;
        if ($user) {
            $data['roleName'] = Database::fetch("SELECT name FROM roles WHERE id = ?", [$user['role_id']])['name'] ?? 'User';
            $data['initials'] = strtoupper(substr($user['name'] ?? 'U', 0, 1));
            $data['notifCount'] = Database::fetch("SELECT COUNT(*) c FROM notices WHERE society_id " . ($user['society_id'] ? "={$user['society_id']}" : "IS NOT NULL") . " AND deleted_at IS NULL AND published_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)")['c'] ?? 0;
        }
        extract($data);
        ob_start();
        require $viewPath;
        $content = ob_get_clean();
        // Detect auth views — use auth layout, not main layout
        if ($data['raw'] ?? false) {
            echo $content;
        } elseif (strpos($name, 'auth/') === 0) {
            $layout = $this->config['paths']['app'] . '/Views/layouts/auth.php';
            require $layout;
        } else {
            $layout = $this->config['paths']['app'] . '/Views/layouts/main.php';
            require $layout;
        }
    }

    protected function json(array $data, int $code = 200): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_PRETTY_PRINT);
        exit;
    }

    protected function requireAuth(): void
    {
        if (!Auth::check()) {
            if ($this->isApi()) {
                $this->json(['error' => 'Unauthorized'], 401);
            }
            Helpers::redirect(Helpers::baseUrl('login'));
        }
        $this->authUser = Auth::user();
    }

    protected function requirePermission(string $perm): void
    {
        $this->requireAuth();
        if (!RBAC::can($perm)) {
            if ($this->isApi()) {
                $this->json(['error' => 'Forbidden'], 403);
            }
            http_response_code(403);
            $this->view('errors/403');
            exit;
        }
    }

    protected function isApi(): bool
    {
        return str_starts_with($_SERVER['REQUEST_URI'] ?? '', '/api/');
    }

    protected function input(string $key = null, $default = null)
    {
        $src = $_POST + $_GET;
        if ($key === null) {
            return Helpers::sanitizeInput($src);
        }
        return Helpers::sanitizeInput($src[$key] ?? $default);
    }

    protected function societyId(): ?int
    {
        if (!empty($this->authUser['society_id'])) {
            return (int) $this->authUser['society_id'];
        }
        // Super admin / system-wide: fall back to first society
        $first = Database::fetch("SELECT id FROM societies WHERE deleted_at IS NULL ORDER BY id LIMIT 1");
        return $first ? (int) $first['id'] : null;
    }
}
