@echo off
cd /d "%~dp0"
echo ========================================
echo  MONITORING ROUTER KOMINFO
echo ========================================
echo.
echo Melakukan ping ke 5 router Kominfo...
echo.
php update_wifi_cron.php
echo.
echo ========================================
echo  Selesai!
echo.
pause