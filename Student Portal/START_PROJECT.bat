@echo off
REM Start XAMPP Student Portal
REM This script starts XAMPP and opens the Student Portal in browser

echo Starting XAMPP...
start "" "C:\xampp\xampp-control.exe"

REM Wait for XAMPP to start
timeout /t 3 /nobreak

echo.
echo Waiting for Apache and MySQL to start...
echo Please click "Start" buttons for Apache and MySQL in XAMPP Control Panel
echo.
timeout /t 8 /nobreak

REM Open browser
echo Opening Student Portal in browser...
start "" "http://localhost/student-portal/index.php"

echo.
echo ========================================
echo Student Portal is ready!
echo URL: http://localhost/student-portal/
echo phpMyAdmin: http://localhost/phpmyadmin
echo ========================================
