@echo off
REM Setup hosts file entry for api.laravel on Windows
REM Run this script as Administrator

setlocal enabledelayedexpansion

set HOSTS_FILE=%WINDIR%\System32\drivers\etc\hosts
set HOST_ENTRY=127.0.0.1 api.laravel

echo.
echo ================================
echo Invoiceable - Hosts File Setup
echo ================================
echo.

REM Check if running as Administrator
net session >nul 2>&1
if %errorLevel% neq 0 (
    echo [ERROR] This script requires Administrator privileges
    echo.
    echo Please run Command Prompt as Administrator:
    echo 1. Right-click on Command Prompt
    echo 2. Select "Run as Administrator"
    echo 3. Navigate to the project directory
    echo 4. Run: scripts\setup-hosts.bat
    echo.
    pause
    exit /b 1
)

REM Check if entry already exists
findstr /I "api.laravel" "%HOSTS_FILE%" >nul 2>&1
if %errorLevel% equ 0 (
    echo [OK] Entry already exists in hosts file
    echo.
    findstr /I "api.laravel" "%HOSTS_FILE%"
    echo.
    pause
    exit /b 0
)

REM Add entry to hosts file
echo Adding entry to hosts file...
echo %HOST_ENTRY% >> "%HOSTS_FILE%"

if %errorLevel% equ 0 (
    echo [SUCCESS] Successfully added hosts entry
    echo Entry: %HOST_ENTRY%
    echo.
    echo Hosts file location: %HOSTS_FILE%
    echo.
    echo ================================
    echo Setup Complete!
    echo ================================
    echo.
    echo You can now access the application at:
    echo http://api.laravel
    echo.
    echo To verify, open a terminal and run:
    echo ping api.laravel
    echo.
) else (
    echo [ERROR] Failed to add hosts entry
    echo Please check that you have write permissions to: %HOSTS_FILE%
    echo.
)

pause
