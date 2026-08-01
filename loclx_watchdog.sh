#!/bin/bash
# LocalXpose Watchdog - Auto Restart Script
# Usage: ./loclx_watchdog.sh {start|stop|status|watchdog}

LOG="/root/project/loclx.log"
PID_FILE="/root/project/loclx.pid"

start() {
    if pgrep -x loclx > /dev/null 2>&1; then
        echo "LocalXpose already running (PID: $(pgrep -x loclx | head -1))"
        return 0
    fi
    echo "Starting LocalXpose..."
    setsid nohup loclx tunnel http --to 127.0.0.1:8080 --region ap --https-redirect \
        </dev/null > "$LOG" 2>&1 &
    echo $! > "$PID_FILE"
    echo "LocalXpose started (PID: $!)"
}

stop() {
    for pid in $(pgrep -x loclx); do
        kill "$pid" 2>/dev/null
    done
    rm -f "$PID_FILE"
    echo "LocalXpose stopped"
}

status() {
    if pgrep -x loclx > /dev/null 2>&1; then
        URL=$(tr -d '\033' < "$LOG" 2>/dev/null | sed 's/\[[0-9;]*[a-zA-Z]//g' | grep -oE '[a-z0-9]{10}\.ap\.loclx\.io' | tail -1)
        echo "LocalXpose RUNNING (PID: $(pgrep -x loclx | head -1))"
        echo "Tunnel: https://$URL/ems"
    else
        echo "LocalXpose STOPPED"
    fi
}

watchdog() {
    echo "Starting LocalXpose Watchdog (checks every 60s)..."
    while true; do
        if ! pgrep -x loclx > /dev/null 2>&1; then
            echo "$(date): LocalXpose stopped, restarting..."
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
