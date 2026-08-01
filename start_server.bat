@echo off
title EMS Server - Employee Management System
:restart
echo [%date% %time%] Starting EMS Server on port 8000...
php -S 0.0.0.0:8000 -t "C:\Users\Administrator\Desktop" "C:\Users\Administrator\Desktop\ems\router.php"
echo [%date% %time%] Server stopped. Restarting in 3 seconds...
timeout /t 3 /nobreak >nul
goto restart
