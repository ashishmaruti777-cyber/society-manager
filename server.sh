#!/bin/bash
# EMS Server - Auto Restart Script

EMS_DIR="/root/ems"
LOG="/root/ems/server.log"
PID_FILE="/root/ems/server.pid"

start() {
    # Check if already running
    if [ -f "$PID_FILE" ]; then
        OLD_PID=$(cat "$PID_FILE")
        if kill -0 "$OLD_PID" 2>/dev/null; then
            echo "Server already running (PID: $OLD_PID)"
            return 0
        fi
    fi

    # Start MariaDB if not running
    if ! pgrep -x mariadbd > /dev/null 2>&1; then
        echo "Starting MariaDB..."
        mariadbd --user=root &
        sleep 3
    fi

    # Start PHP server
    echo "Starting EMS Server..."
    nohup php -S 0.0.0.0:8080 -t /root "$EMS_DIR/router.php" > "$LOG" 2>&1 &
    echo $! > "$PID_FILE"
    echo "EMS Server started (PID: $!)"
    echo "URL: http://localhost:8080/ems/auth/login.php"
}

stop() {
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 "$PID" 2>/dev/null; then
            kill "$PID"
            echo "Server stopped (PID: $PID)"
        fi
        rm -f "$PID_FILE"
    fi
    # Also kill any stray php servers
    pkill -f "php -S 0.0.0.0:8080" 2>/dev/null
}

status() {
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 "$PID" 2>/dev/null; then
            echo "Server RUNNING (PID: $PID)"
        else
            echo "Server STOPPED (stale PID file)"
        fi
    else
        echo "Server STOPPED"
    fi
    # Check MariaDB
    if pgrep -x mariadbd > /dev/null 2>&1; then
        echo "MariaDB RUNNING"
    else
        echo "MariaDB STOPPED"
    fi
}

case "$1" in
    start)  start ;;
    stop)   stop ;;
    restart) stop; sleep 2; start ;;
    status) status ;;
    *)      echo "Usage: $0 {start|stop|restart|status}" ;;
esac
