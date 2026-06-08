@echo off
setlocal enabledelayedexpansion

echo.
echo ╔═════════════════════════════════════════════════════════╗
echo ║  Starting Invoiceable with Docker                       ║
echo ╚═════════════════════════════════════════════════════════╝
echo.

REM Check if Docker is installed
docker --version >/dev/null 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker is not installed. Please install Docker Desktop first.
    pause
    exit /b 1
)

REM Check if Docker Compose is installed
docker-compose --version >/dev/null 2>&1
if %errorlevel% neq 0 (
    echo ❌ Docker Compose is not installed. Please install Docker Desktop first.
    pause
    exit /b 1
)

REM Create .env.local if it doesn't exist
if not exist ".env.local" (
    echo 📝 Creating .env.local from .env.docker...
    copy .env.docker .env.local
    echo ✅ .env.local created
)

echo.
echo 🐳 Building and starting Docker containers...
echo    This may take a few minutes on first run...
echo.

REM Build and start containers
docker-compose up --build

pause
