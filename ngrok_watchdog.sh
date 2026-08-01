#!/bin/bash
# Ngrok Watchdog - Auto Restart Script

LOG="/root/ems/ngrok.log"
PID_FILE="/root/ems/ngrok.pid"

start() {
    # Check if already running
    if [ -f "$PID_FILE" ]; then
        OLD_PID=$(cat "$PID_FILE")
        if kill -0 "$OLD_PID" 2>/dev/null; then
            echo "Ngrok already running (PID: $OLD_PID)"
            return 0
        fi
    fi

    echo "Starting Ngrok..."
    nohup ngrok http 8080 --log=stdout > "$LOG" 2>&1 &
    echo $! > "$PID_FILE"
    echo "Ngrok started (PID: $!)"
}

stop() {
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 "$PID" 2>/dev/null; then
            kill "$PID"
            echo "Ngrok stopped (PID: $PID)"
        fi
        rm -f "$PID_FILE"
    fi
    pkill -f "ngrok http 8080" 2>/dev/null
}

status() {
    if [ -f "$PID_FILE" ]; then
        PID=$(cat "$PID_FILE")
        if kill -0 "$PID" 2>/dev/null; then
            echo "Ngrok RUNNING (PID: $PID)"
        else
            echo "Ngrok STOPPED (stale PID file)"
        fi
    else
        echo "Ngrok STOPPED"
    fi
}

watchdog() {
    echo "Starting Ngrok Watchdog (checks every 60s)..."
    while true; do
        if ! pgrep -f "ngrok http 8080" > /dev/null 2>&1; then
            echo "$(date): Ngrok stopped, restarting..."
            start
        fi
        sleep 60
    done
}

case "$1" in
    start)    start ;;
    stop)     stop ;;
    restart)  stop; sleep 2; start ;;
    status)   status ;;
    watchdog) watchdog ;;
    *)        echo "Usage: $0 {start|stop|restart|status|watchdog}" ;;
esac