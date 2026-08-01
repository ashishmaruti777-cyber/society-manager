#!/bin/bash
# Watchdog - checks server every 60 seconds, auto-restart if down

while true; do
    sleep 60

    # Check MariaDB
    if ! pgrep -x mariadbd > /dev/null 2>&1; then
        echo "$(date): MariaDB down, restarting..." >> /root/ems/watchdog.log
        mariadbd --user=root &
        sleep 3
    fi

    # Check PHP server
    if ! pgrep -f "php -S 0.0.0.0:8080" > /dev/null 2>&1; then
        echo "$(date): PHP server down, restarting..." >> /root/ems/watchdog.log
        nohup php -S 0.0.0.0:8080 -t /root /root/ems/router.php >> /root/ems/server.log 2>&1 &
        echo $! > /root/ems/server.pid
    fi
done
