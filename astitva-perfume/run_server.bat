@echo off
title Astitva Perfumes - Luxury E-Commerce Server
echo =====================================================================
echo           ASTITVA PERFUMES - HAUTE PARFUMERIE E-COMMERCE
echo =====================================================================
echo.
echo Initializing Local PHP Web Server on http://localhost:8000 ...
echo.

if exist "C:\xampp\php\php.exe" (
    set PHP_EXE=C:\xampp\php\php.exe
) else (
    where php >nul 2>nul
    if %ERRORLEVEL% equ 0 (
        set PHP_EXE=php
    ) else (
        echo [ERROR] PHP executable was not found in C:\xampp\php\php.exe or system PATH!
        echo Please ensure PHP or XAMPP is installed.
        pause
        exit /b 1
    )
)

echo Starting PHP built-in web server with %PHP_EXE%...
echo Storefront URL:      http://localhost:8000
echo Admin Control URL:   http://localhost:8000/admin
echo Admin Login:         admin@astitvaperfumes.com / Admin@12345
echo Customer Login:      customer@example.com / Customer@123
echo.
echo Press Ctrl+C in this terminal window to stop the server at any time.
echo.

start http://localhost:8000
"%PHP_EXE%" -S localhost:8000
pause
