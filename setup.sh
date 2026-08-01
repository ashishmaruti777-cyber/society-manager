#!/bin/bash
# Termux / Linux quick-start for SocietyManager.
# Usage: bash setup.sh
set -e

echo "== SocietyManager setup =="

# 1. Install PHP extensions if on Debian/Ubuntu
if command -v apt-get >/dev/null 2>&1; then
  echo "Installing php, php-mysql, php-gd, apache2, mariadb..."
  apt-get update -qq
  apt-get install -y php php-mysql php-gd apache2 mariadb-server 2>/dev/null || true
fi

# 2. Start database
if command -v mysqld_safe >/dev/null 2>&1; then
  mysqld_safe --skip-grant-tables=0 >/tmp/mysql.log 2>&1 &
elif command -v service >/dev/null 2>&1; then
  service mariadb start 2>/dev/null || service mysql start 2>/dev/null || true
fi
sleep 3

# 3. Create database
mysql -u root -e "CREATE DATABASE IF NOT EXISTS society_manager CHARACTER SET utf8mb4;" 2>/dev/null || \
mysql -u root -h 127.0.0.1 -e "CREATE DATABASE IF NOT EXISTS society_manager CHARACTER SET utf8mb4;"

# 4. Run migrations & seed
php database/migrate.php
php database/seed.php
php database/seed_demo.php

# 5. Apache config (manual step reminder)
echo "Done. Add this Apache Alias and restart apache2:"
echo '  Alias /ems '"$PWD"'/public'
echo '  <Directory '"$PWD"'/public> AllowOverride All Require all granted </Directory>'
echo "Then visit http://localhost/ems  (admin@society.com / admin123)"
