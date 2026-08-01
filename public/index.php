<?php
/**
 * Front controller entry point.
 */
require_once __DIR__ . '/../app/Config/Database.php';
require_once __DIR__ . '/../app/Helpers/Helpers.php';
require_once __DIR__ . '/../app/Middleware/Auth.php';
require_once __DIR__ . '/../app/Middleware/RBAC.php';
require_once __DIR__ . '/../app/Middleware/AuditLog.php';
require_once __DIR__ . '/../app/Middleware/Middleware.php';
require_once __DIR__ . '/../app/Controllers/Controller.php';
require_once __DIR__ . '/../app/Helpers/Lang.php';
require_once __DIR__ . '/../app/Routes/Router.php';

Auth::startSession();

// Load UI language from saved setting (fallback: cookie / English)
try {
    $socId = Auth::user()['society_id'] ?? null;
    $locRow = $socId
        ? Database::fetch("SELECT value FROM settings WHERE society_id = ? AND `key` = 'language'", [$socId])
        : Database::fetch("SELECT value FROM settings WHERE society_id IS NULL AND `key` = 'language'");
    Lang::load($locRow['value'] ?? ($_COOKIE['lang'] ?? 'en'));
} catch (Throwable $e) {
    Lang::load('en');
}

// Autoloader for Controllers, Models, Helpers
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/Controllers/' . $class . '.php',
        __DIR__ . '/../app/Models/' . $class . '.php',
        __DIR__ . '/../app/Helpers/' . $class . '.php',
    ];
    foreach ($paths as $p) {
        if (file_exists($p)) {
            require $p;
            return;
        }
    }
});

$router = new Router();

// Load route definitions
require_once __DIR__ . '/../app/Routes/web.php';

$router->dispatch();
