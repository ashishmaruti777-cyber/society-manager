# AGENTS.md

This is **SocietyManager**, a PHP 8 MVC society/apartment management system.

## Architecture
- **Entry points**: `public/index.php` (web) and `public/api/index.php` (REST API).
- **Routing**: `app/Routes/web.php` registers GET/POST routes to `Controller@action`.
- **Controllers**: `app/Controllers/*.php` (autoloaded by class name).
- **Views**: `app/Views/<module>/<action>.php`, wrapped by `app/Views/layouts/main.php`.
  Auth views use `app/Views/layouts/auth.php`.
- **DB access**: `app/Config/Database.php` — always use `Database::query/insert/update/fetch*`
  with **prepared statements** (never string-interpolate user input into SQL).
- **Auth/RBAC**: `app/Middleware/Auth.php`, `app/Middleware/RBAC.php`, `app/Middleware/Middleware.php`.
- **Helpers**: `app/Helpers/Helpers.php` (escape, csrf, redirect, log), `Lang.php`, `QRCode.php`, `Barcode.php`.

## Rules (enforced by project spec)
1. Use prepared statements everywhere (SQL injection safe).
2. Escape all output with `Helpers::escape()`.
3. Every POST/PUT/DELETE route must go through `CsrfMiddleware`.
4. Gate actions with `RBAC::can('permission.key')` or `requirePermission()`.
5. Soft-delete where the table has `deleted_at`; otherwise hard delete.
6. Coerce empty string inputs to `null` (handled in `Database::insert/update`).

## Common tasks
- Add a module: create `app/Controllers/XController.php`, `app/Views/x/index.php`,
  register routes in `app/Routes/web.php`, add RBAC permissions in `database/seed.php`.
- Run migrations: `php database/migrate.php`. Seed: `php database/seed.php`. Demo data: `php database/seed_demo.php`.
- Backup: `php database/backup.php` → `storage/backups/`.

## Testing
- Apache serves `/ems` → `public/`. Login: `admin@society.com` / `admin123`.
- Smoke test: `for p in dashboard societies; do curl -s -b cookie -o /dev/null -w "%{http_code}" /ems/$p; done`
