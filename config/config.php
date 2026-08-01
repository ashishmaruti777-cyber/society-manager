<?php
/**
 * Global application configuration & helpers.
 */
define('APP_NAME', 'Employee Management System');
define('BASE_URL', '/ems');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('BACKUP_PATH', __DIR__ . '/../backups/');
define('TIMEZONE', 'Asia/Kolkata');

date_default_timezone_set(TIMEZONE);

/**
 * Start a secure session once.
 */
function start_session_safe(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        ini_set('session.cookie_httponly', 1);
        ini_set('session.cookie_secure', 0);
        ini_set('session.use_strict_mode', 1);
        session_start();
    }
}

/**
 * Sanitize a string for safe HTML output.
 */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect helper.
 */
function redirect(string $path): void
{
    header('Location: ' . BASE_URL . '/' . ltrim($path, '/'));
    exit;
}

/**
 * Require a logged-in user, otherwise go to login.
 */
function require_login(): void
{
    start_session_safe();
    if (empty($_SESSION['user_id']) && empty($_SESSION['emp_id'])) {
        redirect('auth/login.php');
    }
}

/**
 * Require a specific role (admin|employee).
 */
function require_role(string $role): void
{
    require_login();
    $userRole = $_SESSION['role'] ?? '';
    if ($role === 'admin') {
        // Admin panel: allow admin and all custom roles (Manager, HR, etc.)
        if ($userRole === 'employee') {
            redirect('employee/index.php');
        }
    } elseif ($userRole !== $role) {
        redirect('index.php');
    }
}

/* ---------------- CSRF protection ---------------- */

function csrf_token(): string
{
    start_session_safe();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . csrf_token() . '">';
}

function csrf_verify(?string $token): bool
{
    start_session_safe();
    if (empty($token) || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/* ---------------- Flash messages ---------------- */

function set_flash(string $msg, string $type = 'success'): void
{
    start_session_safe();
    $_SESSION['flash'] = ['msg' => $msg, 'type' => $type];
}

function get_flash(): ?array
{
    start_session_safe();
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/**
 * Generate a human-readable employee ID, e.g. EMP-00001.
 */
function generate_employee_id(PDO $pdo): string
{
    $stmt = $pdo->query('SELECT COUNT(*) AS c FROM employees');
    $count = (int) $stmt->fetchColumn();
    return 'EMP-' . str_pad($count + 1, 5, '0', STR_PAD_LEFT);
}

/* ---------------- Module Permissions ---------------- */

function get_user_permissions(PDO $pdo): array
{
    start_session_safe();
    $role = $_SESSION['role'] ?? '';
    if ($role === 'admin') {
        return ['all' => true];
    }
    $stmt = $pdo->prepare('SELECT permissions FROM roles WHERE name = ?');
    $stmt->execute([$role]);
    $row = $stmt->fetch();
    if (!$row) return [];
    $perms = json_decode($row['permissions'] ?? '{}', true);
    return is_array($perms) ? $perms : [];
}

function has_permission(PDO $pdo, string $module, string $action = 'view'): bool
{
    $perms = get_user_permissions($pdo);
    if (!empty($perms['all'])) return true;
    if (empty($perms[$module])) return false;
    $modulePerms = explode(',', $perms[$module]);
    return in_array($action, $modulePerms);
}

function check_permission(PDO $pdo, string $module, string $action): void
{
    if (!has_permission($pdo, $module, $action)) {
        set_flash('You do not have permission for this action.', 'danger');
        redirect('admin/index.php');
    }
}
