# SocietyManager — Society & Apartment Management System

A secure, modular, production-ready web application for managing housing societies,
apartments, and gated communities. Built with **PHP 8+ (MVC)**, **MariaDB/MySQL**,
**Bootstrap 5**, and a **PWA** front-end. Designed to run on **Termux + OpenCode** (Android)
or any LAMP/Apache stack.

## Features

- **Multi-society / multi-role** with **Role Based Access Control (RBAC)** — 11 roles:
  Super Admin, Society Admin, Committee, Accountant, Security, Resident, Tenant, Owner,
  Staff, Vendor, Visitor.
- **Authentication**: login, logout, forgot-password (OTP), OTP login, two-factor (TOTP),
  secure session management, login history.
- **Modules**: Societies, Blocks/Towers, Floors, Flats, Residents, Staff (attendance/leave/
  salary), Visitors (QR passes), Vehicles & Parking, Complaints, Maintenance & Finance
  (auto bill generation, payments, receipts), Notices, Facility Bookings, Documents.
- **Dashboard** with charts (income vs expense, occupancy) and live statistics.
- **Reports** exportable to CSV (financial, occupancy, complaint, visitor).
- **REST API** with JSON responses and API-key auth; interactive API docs page.
- **Security**: password hashing (bcrypt), CSRF protection, XSS escaping, prepared statements
  (SQL injection safe), input validation, audit logs, soft deletes, secure sessions.
- **PWA**: manifest + service worker, light/dark theme, responsive mobile-first UI,
  toasts, loading overlays.
- **Utilities**: QR & barcode generation, multi-language (English/Hindi/Gujarati),
  database backup & rotation, settings manager.

## Technology Stack

| Layer    | Tech |
|----------|------|
| Frontend | HTML5, CSS3, JavaScript ES6+, Bootstrap 5, Bootstrap Icons, Chart.js |
| Backend  | PHP 8.4+ (custom MVC), REST API |
| Database | MariaDB / MySQL (normalized, FKs, indexes, soft deletes) |
| Server   | Apache 2.4 with mod_rewrite |
| Mobile   | Termux + OpenCode on Android |

## Installation (Termux / Linux)

```bash
# 1. Prerequisites
pkg install php apache2 mariadb git
# or on Debian/Ubuntu: apt install php php-mysql php-gd apache2 mariadb-server

# 2. Start services
mysqld_safe &            # or: service mariadb start
service apache2 start

# 3. Create database & import schema
mysql -u root -e "CREATE DATABASE society_manager CHARACTER SET utf8mb4;"
mysql -u root -e "ALTER USER 'root'@'localhost' IDENTIFIED VIA mysql_native_password USING PASSWORD('');"

# 4. Deploy (copy project to web root or use an Alias)
# Example Apache alias in 000-default.conf:
#   Alias /ems /path/to/ems/public
#   <Directory /path/to/ems/public> AllowOverride All Require all granted </Directory>
a2enmod rewrite
service apache2 restart

# 5. Run migrations + seed
cd /path/to/ems
php database/migrate.php
php database/seed.php
```

## Default Login

- **Email**: `admin@society.com`
- **Password**: `admin123`
- (Change immediately in production.)

## Project Structure

```
ems/
├── app/
│   ├── Config/         # config.php, Database.php, migrations runner
│   ├── Controllers/    # MVC controllers (Auth, Society, Finance, ...)
│   ├── Helpers/        # Helpers, Lang, QRCode, Barcode
│   ├── Middleware/     # Auth, RBAC, AuditLog, CSRF
│   ├── Models/         # (extend as needed)
│   ├── Views/          # Blade-style PHP views + layouts
│   ├── Routes/         # web.php (router definitions)
│   └── lang/           # en.php, hi.php, gu.php
├── public/             # web root: index.php, api/, assets/, uploads/
├── database/           # migrations/, seed.php, backup.php, migrate.php
├── storage/            # logs/, backups/
└── docs/               # additional documentation
```

## REST API

Base URL: `/ems/api/`. Auth via session cookie or header `X-API-KEY`.
See the in-app **API Documentation** page (`/ems/api-docs`) or `/ems/api/docs` (JSON).

Example:
```bash
curl "http://localhost/ems/api/qr?text=VISITOR123"
curl -H "X-API-KEY: SOCIETY_API_DEMO_KEY" "http://localhost/ems/api/dashboard"
```

## Backups

```bash
php database/backup.php     # dumps DB + uploads into storage/backups (keeps last 10)
```

Schedule with cron for automated nightly backups.

## Security Notes

- All SQL uses prepared statements (PDO).
- All output is escaped with `htmlspecialchars`.
- CSRF tokens on every state-changing request.
- Passwords hashed with bcrypt (cost 12).
- Audit trail recorded for create/update/delete/login/logout.
- Configure a strong DB password and HTTPS in production; restrict the
  `X-API-KEY` value in `public/api/index.php`.

## License

MIT — free for personal and commercial use.
