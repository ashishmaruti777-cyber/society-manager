#!/bin/bash
# EMS Linux Auto Backup Script
# Runs via cron: daily at midnight

BACKUP_DIR="/root/ems/backups"
CONFIG="$BACKUP_DIR/auto_config.json"
LOG="$BACKUP_DIR/backup.log"
DB_HOST="localhost"
DB_NAME="ems"
DB_USER="root"
DB_PASS=""

mkdir -p "$BACKUP_DIR"

echo "[$(date '+%Y-%m-%d %H:%M:%S')] Starting auto backup..." >> "$LOG"

# Check if enabled
if [ -f "$CONFIG" ]; then
    enabled=$(grep -o '"enabled":\s*true' "$CONFIG" || true)
    if [ -z "$enabled" ]; then
        echo "[$(date '+%Y-%m-%d %H:%M:%S')] Auto backup disabled in config" >> "$LOG"
        exit 0
    fi
fi

# Create backup
FILENAME="ems_backup_$(date +%Y%m%d_%H%M%S).sql"
FILEPATH="$BACKUP_DIR/$FILENAME"

mysqldump --host="$DB_HOST" --user="$DB_USER" --password="$DB_PASS" \
    --routines --skip-lock-tables "$DB_NAME" > "$FILEPATH" 2>> "$LOG"

if [ $? -eq 0 ] && [ -s "$FILEPATH" ]; then
    SIZE=$(stat -c%s "$FILEPATH")
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Backup completed: $FILENAME ($SIZE bytes)" >> "$LOG"

    # Update config last_run
    if [ -f "$CONFIG" ]; then
        tmp=$(mktemp)
        sed "s/\"last_run\":.*/\"last_run\": \"$(date '+%Y-%m-%d %H:%M:%S')\",/" "$CONFIG" > "$tmp"
        mv "$tmp" "$CONFIG"
    fi

    # Prune old backups (keep max 30)
    MAX_BACKUPS=30
    if [ -f "$CONFIG" ]; then
        MAX_BACKUPS=$(grep -o '"max_backups":\s*[0-9]*' "$CONFIG" | grep -o '[0-9]*')
        MAX_BACKUPS=${MAX_BACKUPS:-30}
    fi

    BACKUP_COUNT=$(ls -1 "$BACKUP_DIR"/ems_backup_*.sql 2>/dev/null | wc -l)
    if [ "$BACKUP_COUNT" -gt "$MAX_BACKUPS" ]; then
        DELETE_COUNT=$((BACKUP_COUNT - MAX_BACKUPS))
        ls -1t "$BACKUP_DIR"/ems_backup_*.sql | tail -n "$DELETE_COUNT" | xargs rm -f
        echo "[$(date '+%Y-%m-%d %H:%M:%S')] Pruned $DELETE_COUNT old backups" >> "$LOG"
    fi

    # Log to database
    php -r "
        require_once '/root/ems/config/db.php';
        try {
            \$pdo->exec('CREATE TABLE IF NOT EXISTS backups (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                file_name VARCHAR(255) NOT NULL,
                size BIGINT DEFAULT 0,
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4');
            \$stmt = \$pdo->prepare('INSERT INTO backups (file_name, size) VALUES (?, ?)');
            \$stmt->execute(['$FILENAME', $SIZE]);
        } catch (Throwable \$e) { echo 'DB log error: '.\$e->getMessage(); }
    " 2>> "$LOG"
else
    echo "[$(date '+%Y-%m-%d %H:%M:%S')] Backup FAILED" >> "$LOG"
    rm -f "$FILEPATH"
fi
