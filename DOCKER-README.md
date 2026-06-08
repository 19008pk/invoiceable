# 🐳 Invoiceable - Docker Development Setup Guide

Welcome to Invoiceable! This guide will help you set up and run the application using Docker on your local machine.

## 📋 Table of Contents

- [Prerequisites](#prerequisites)
- [Quick Start](#quick-start)
- [Environment Setup](#environment-setup)
- [Accessing the Application](#accessing-the-application)
- [Available Services](#available-services)
- [Common Development Tasks](#common-development-tasks)
- [Troubleshooting](#troubleshooting)
- [Project Structure](#project-structure)

---

## 📦 Prerequisites

Before you begin, ensure you have the following installed on your machine:

### Required
- **Docker** (v20.10+) - [Install Docker](https://docs.docker.com/get-docker/)
- **Docker Compose** (v2.0+) - [Install Docker Compose](https://docs.docker.com/compose/install/)
- **Git** - [Install Git](https://git-scm.com/)

### System Requirements
- **RAM**: Minimum 4GB (8GB+ recommended)
- **Disk Space**: Minimum 5GB free space
- **OS**: macOS, Linux, or Windows with WSL2

### Verify Installation

Run these commands to verify everything is installed:

```bash
docker --version        # Should show Docker version 20.10+
docker-compose --version  # Should show Docker Compose version 2.0+
git --version           # Should show Git version
```

---

## 🚀 Quick Start

### Step 1: Clone the Repository

```bash
git clone <repository-url> invoiceable
cd invoiceable
```

### Step 2: Configure Hosts File

You need to add an entry to your system's hosts file to access the application via `api.laravel`.

#### On macOS/Linux:

```bash
# Open hosts file in your favorite editor
sudo nano /etc/hosts

# Add this line:
127.0.0.1 api.laravel

# Save and exit (Ctrl+X, then Y, then Enter in nano)
```

#### On Windows:

1. Open Notepad as Administrator
2. Go to: `C:\Windows\System32\drivers\etc\hosts`
3. Add this line at the end:
   ```
   127.0.0.1 api.laravel
   ```
4. Save and close

#### Using Script (macOS/Linux):

```bash
echo "127.0.0.1 api.laravel" | sudo tee -a /etc/hosts
```

### Step 3: Start Docker Services

```bash
make setup
```

This command will:
1. ✅ Build Docker images
2. ✅ Start all services (API, Database, Redis, Nginx, pgAdmin)
3. ✅ Install PHP dependencies
4. ✅ Generate application key
5. ✅ Run database migrations
6. ✅ Create a demo tenant

**Estimated time**: 2-3 minutes for first-time setup

### Step 4: Verify Setup

```bash
# Check if all services are running
make ps

# View logs
make logs
```

### Step 5: Access the Application

Open your browser and visit:

```
http://api.laravel
```

You should see the Laravel welcome page, confirming everything is working!

---

## 🔧 Environment Setup

### Understanding the Environment

The application uses environment variables to configure different services. These are automatically loaded from `.env` file.

### Key Environment Variables

```env
# Application
APP_ENV=local              # Environment (local, production)
APP_DEBUG=true             # Enable debug mode
APP_URL=http://api.laravel # Application URL

# Database (PostgreSQL)
DB_CONNECTION=pgsql        # Database type
DB_HOST=postgres           # Docker service name
DB_PORT=5432               # Database port
DB_DATABASE=invoiceable    # Database name
DB_USERNAME=invoiceable    # Database user
DB_PASSWORD=invoiceable    # Database password

# Cache & Session (Redis)
CACHE_DRIVER=redis         # Cache driver
SESSION_DRIVER=redis       # Session storage
REDIS_HOST=redis           # Redis service name
REDIS_PORT=6379            # Redis port
```

### Creating .env File

The `.env` file is automatically created from `.env.example` during setup. If you need to create it manually:

```bash
cp .env.example apps/api/.env
```

### Modifying Environment Variables

To change environment variables:

1. Edit `docker-compose.yml` (for service environment variables)
2. Or edit `.env` file (for Laravel configuration)
3. Restart services: `make down && make up`

---

## 🌐 Accessing the Application

### Development URLs

| Service | URL | Purpose |
|---------|-----|---------|
| **API** | `http://api.laravel` | Main application |
| **pgAdmin** | `http://localhost:5050` | Database management |
| **Direct API** | `http://localhost:8000` | Direct Laravel dev server (if needed) |

### Database Access via pgAdmin

1. Open `http://localhost:5050` in your browser
2. Login with:
   - **Email**: `admin@invoiceable.local`
   - **Password**: `admin`
3. Create a new server connection:
   - **Host**: `postgres` (or `localhost`)
   - **Port**: `5432`
   - **Username**: `invoiceable`
   - **Password**: `invoiceable`
   - **Database**: `invoiceable`

### Direct Database Access

If you prefer using a database client on your host machine:

```
Host:     localhost
Port:     5432
Database: invoiceable
Username: invoiceable
Password: invoiceable
```

---

## 🐋 Available Services

### 1. **app** - Laravel API Server
- **Technology**: PHP 8.3 FPM
- **Port**: 8000 (internal), 80 (via Nginx)
- **Status**: Accessible via `http://api.laravel`
- **Hot Reload**: Enabled (code changes reflected immediately)

### 2. **postgres** - PostgreSQL Database
- **Technology**: PostgreSQL 17 Alpine
- **Port**: 5432
- **Data Persistence**: Yes (volumes)
- **Status**: Health checks enabled

### 3. **redis** - Redis Cache & Session Store
- **Technology**: Redis 7 Alpine
- **Port**: 6379
- **Used for**: Caching, sessions, queue management
- **Status**: Health checks enabled

### 4. **nginx** - Web Server
- **Technology**: Nginx Alpine
- **Ports**: 80 (HTTP), 443 (HTTPS - development only)
- **Configuration**: Proxies requests to Laravel app
- **Host**: `api.laravel`

### 5. **pgadmin** - PostgreSQL Management UI
- **Technology**: pgAdmin 4
- **Port**: 5050
- **Purpose**: Web-based database administration
- **Auto-configured**: Database connection ready

---

## 💻 Common Development Tasks

### Starting & Stopping Services

```bash
# Start services
make up

# Stop services
make down

# Restart services
make down && make up

# View service status
make ps
```

### Viewing Logs

```bash
# View all logs (with tail -f)
make logs

# View only app logs
make logs-app

# View only database logs
make logs-db

# View only redis logs
make logs-redis

# View logs from Docker CLI
docker-compose logs -f app
docker-compose logs -f postgres
```

### Accessing the Application Shell

```bash
# Open bash shell in the app container
make shell

# Or use docker-compose directly
docker-compose exec app bash
```

### Running Laravel Artisan Commands

```bash
# From host machine
docker-compose exec app php artisan <command>

# Example: Check migrations
docker-compose exec app php artisan migrate:status

# Example: Create a new model
docker-compose exec app php artisan make:model Product

# Example: Create a new controller
docker-compose exec app php artisan make:controller Api/ProductController
```

### Managing Database

```bash
# Run pending migrations
make migrate

# Reset database (drops all tables and re-runs migrations)
make migrate-fresh

# Seed the database with sample data
make seed

# Create a new tenant
make tenant-create
# Then follow the prompts to enter:
# - Tenant name (e.g., "Demo Company")
# - Tenant slug (e.g., "demo")
# - Tenant domain (e.g., "demo.laravel")
```

### Managing Composer Dependencies

```bash
# Install PHP dependencies
docker-compose exec app composer install

# Update PHP dependencies
docker-compose exec app composer update

# Add a new package
docker-compose exec app composer require vendor/package

# Remove a package
docker-compose exec app composer remove vendor/package
```

### Managing NPM Dependencies

```bash
# Install JavaScript dependencies
docker-compose exec app npm install

# Update JavaScript dependencies
docker-compose exec app npm update

# Add a new package
docker-compose exec app npm install package-name

# Build assets for development
docker-compose exec app npm run dev

# Build assets for production
docker-compose exec app npm run build
```

### Running Tests

```bash
# Run all tests
make test

# Run unit tests only
make test-unit

# Run feature tests only
make test-feature

# Run with detailed output
docker-compose exec app php artisan test --verbose

# Run specific test file
docker-compose exec app php artisan test tests/Feature/TenantResolutionTest.php
```

### Code Quality & Linting

```bash
# Check code style
make lint

# Auto-fix code style issues
make lint-fix

# Run specific linter
docker-compose exec app vendor/bin/pint --test
```

### Building Docker Images

```bash
# Rebuild images (after dependency changes)
make build

# Rebuild without cache
docker-compose build --no-cache

# Check image details
docker images | grep invoiceable
```

---

## 🐛 Troubleshooting

### Common Issues & Solutions

#### 1. **Port Already in Use**

```bash
# Error: Port 80, 5432, or 6379 already in use
# Solution: Identify and stop the conflicting process

# For macOS/Linux:
lsof -i :80      # Check port 80
lsof -i :5432    # Check port 5432
kill -9 <PID>    # Kill process

# For Windows:
netstat -ano | findstr :80
taskkill /PID <PID> /F

# Alternative: Change ports in docker-compose.yml
# Edit the ports section:
# - "8080:80"      # Use 8080 instead of 80
# - "5433:5432"    # Use 5433 instead of 5432
```

#### 2. **Containers Won't Start**

```bash
# Check logs
make logs

# Verify Docker daemon is running
docker ps

# Try rebuilding
make build

# Clean and restart
make clean
make setup
```

#### 3. **Database Connection Error**

```bash
# Check if postgres service is healthy
docker-compose ps postgres

# Check postgres logs
make logs-db

# Verify database is running
docker-compose exec postgres pg_isready -U invoiceable

# Try resetting database
make migrate-fresh
```

#### 4. **Cannot Access api.laravel**

**Problem**: Browser says "Cannot find api.laravel"

**Solution**: Verify hosts file entry:
```bash
# macOS/Linux
cat /etc/hosts | grep api.laravel

# Windows
type C:\Windows\System32\drivers\etc\hosts | findstr api.laravel

# If not found, add it:
echo "127.0.0.1 api.laravel" | sudo tee -a /etc/hosts
```

Then flush DNS:
```bash
# macOS
sudo dscacheutil -flushcache

# Linux
sudo systemctl restart systemd-resolved

# Windows
ipconfig /flushdns
```

#### 5. **Permission Denied Errors**

```bash
# Fix file permissions
docker-compose exec app chmod -R 775 storage bootstrap/cache

# Or use the app's user
docker-compose exec app chown -R www-data:www-data /app/storage /app/bootstrap/cache
```

#### 6. **Out of Disk Space**

```bash
# Clean up Docker resources
docker system prune -a

# Or remove volumes (WARNING: Deletes all data)
make clean
```

#### 7. **Laravel Key Not Set**

```bash
# Generate application key
docker-compose exec app php artisan key:generate

# Or during setup
make setup
```

#### 8. **Redis Connection Fails**

```bash
# Check if Redis is running
docker-compose ps redis

# Test Redis connection
docker-compose exec redis redis-cli ping

# Should return: PONG
```

### Reset Everything

If you're stuck and need a fresh start:

```bash
# Stop and remove all containers, networks, and volumes
make clean-all

# This will also clear vendor and node_modules
# Then start fresh:
make setup
```

### Getting Help

If you still have issues:

1. **Check logs**: `make logs`
2. **Search the issue**: Google the error message
3. **Ask team**: Share logs in team chat
4. **Check Docker**: Run `docker system diagnose` (Docker Desktop)

---

## 📁 Project Structure

```
invoiceable/
├── 📄 README.md                     # Main project documentation
├── 📄 DOCKER.md                     # Detailed Docker guide
├── 📄 DOCKER-README.md              # This file
├── 📄 DOCKER-QUICK-REF.md          # Quick command reference
├── 📄 Makefile                      # Make commands for development
├── 📄 Dockerfile                    # Docker image definition
│
├── 🐳 Docker Configuration
│   ├── docker-compose.yml           # Main services (development)
│   ├── docker-compose.override.yml  # Local overrides
│   ├── docker-compose.prod.yml      # Production configuration
│   ├── .dockerignore                # Files to exclude from Docker build
│   └── docker/
│       └── nginx/
│           ├── nginx.conf           # Nginx main configuration
│           └── conf.d/
│               ├── dev.conf         # Development configuration (api.laravel)
│               └── default.conf     # Production configuration
│
├── 🔧 Setup Scripts
│   └── scripts/
│       ├── docker-setup.sh          # Automated setup script
│       └── docker-down.sh           # Teardown script
│
├── 📚 Documentation
│   ├── 00-FRD.md                    # Functional Requirements
│   ├── 01-product-vision.md         # Product Vision
│   ├── 02-functional-requirements.md
│   ├── 03-system-architecture.md
│   └── ... (more docs)
│
├── 🎯 Application Code
│   └── apps/
│       └── api/                     # Laravel API
│           ├── app/                 # Application code
│           │   ├── Console/         # Artisan commands
│           │   ├── Http/            # Controllers & Middleware
│           │   ├── Models/          # Eloquent models
│           │   ├── Services/        # Business logic
│           │   └── Enums/           # Enumerations
│           ├── database/
│           │   ├── migrations/      # Database migrations
│           │   ├── factories/       # Test factories
│           │   └── seeders/         # Database seeders
│           ├── routes/              # API routes
│           ├── tests/               # Test suite
│           │   ├── Feature/
│           │   └── Unit/
│           ├── storage/             # Logs, cache, uploads
│           ├── bootstrap/           # Framework bootstrap
│           ├── config/              # Configuration files
│           ├── .env                 # Environment variables (created)
│           ├── .env.example         # Environment template
│           ├── composer.json        # PHP dependencies
│           ├── package.json         # JavaScript dependencies
│           └── phpunit.xml          # Test configuration
│
└── .env.example                     # Root environment template
```

---

## 🔄 Development Workflow

### 1. Start Your Day

```bash
# Navigate to project
cd invoiceable

# Start services (if not running)
make up

# Check status
make ps

# View logs
make logs
```

### 2. Make Code Changes

- Edit files in `apps/api/`
- Changes are automatically reflected (hot reload enabled)
- No need to rebuild or restart containers

### 3. Run Tests

```bash
# Before committing
make test

# Or specific tests
docker-compose exec app php artisan test tests/Feature/TenantResolutionTest.php
```

### 4. Verify Code Quality

```bash
# Check code style
make lint

# Auto-fix if issues found
make lint-fix
```

### 5. Work with Database

```bash
# Create migrations
docker-compose exec app php artisan make:migration create_invoices_table --table=invoices

# Run migrations
make migrate

# Create new tenant for testing
make tenant-create
```

### 6. Use Artisan Commands

```bash
# In app container
make shell

# Or from host
docker-compose exec app php artisan <command>
```

### 7. End Your Day

```bash
# Stop services (optional - they can stay running)
make down

# Or if you want to stop everything and clean up
make clean
```

---

## 📝 Tips & Best Practices

### 1. **Keep Docker Updated**
- Regularly update Docker to get security patches
- `docker pull postgres:17-alpine` to get latest database updates

### 2. **Use Make Commands**
- They're faster and less error-prone than typing full docker-compose commands
- Run `make help` to see all available commands

### 3. **Hot Reload for Development**
- All code changes in `apps/api/` are immediately reflected
- No need to restart containers for code changes
- Only restart if you change environment variables or dependencies

### 4. **Database Backups**
- Use pgAdmin UI to export database
- Or use: `docker-compose exec postgres pg_dump -U invoiceable invoiceable > backup.sql`

### 5. **Preserve Data**
- Docker volumes persist data between container restarts
- Only run `make clean` when you want to completely reset

### 6. **Team Collaboration**
- Everyone uses the same Docker setup
- No "works on my machine" issues
- Consistent PHP, database, Redis versions

### 7. **Performance Tips**
- Use `make logs-app` instead of `make logs` for less output
- Run `docker system prune` occasionally to free disk space
- Disable unused services if needed

---

## 🔒 Security Notes

### Development Only

These default credentials are for **local development only**:
- Database: `invoiceable` / `invoiceable`
- pgAdmin: `admin@invoiceable.local` / `admin`

### For Production

When deploying to production:
1. Use strong, unique passwords
2. Use environment-specific `.env` files
3. Enable HTTPS
4. Restrict network access
5. Use secrets management for sensitive data

---

## 📚 Additional Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Documentation](https://docs.docker.com/compose/)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Redis Documentation](https://redis.io/documentation)
- [Nginx Documentation](https://nginx.org/en/docs/)

---

## ✅ Quick Checklist

Complete this checklist to ensure setup is correct:

- [ ] Docker and Docker Compose installed and verified
- [ ] Repository cloned
- [ ] `api.laravel` added to hosts file
- [ ] `make setup` completed successfully
- [ ] All services running (`make ps`)
- [ ] Can access `http://api.laravel` in browser
- [ ] Can access pgAdmin at `http://localhost:5050`
- [ ] Database connection successful
- [ ] Tests passing (`make test`)
- [ ] IDE configured for project

---

## 🎉 You're All Set!

You now have a fully functional development environment for Invoiceable running in Docker. 

### Next Steps:

1. **Read the Functional Requirements**: Check [FRD.md](00-FRD.md)
2. **Explore the API**: Visit `http://api.laravel`
3. **Check Database**: Access pgAdmin at `http://localhost:5050`
4. **Run Tests**: Execute `make test`
5. **Start Coding**: Begin working on features!

### Need Help?

- Check this document's [Troubleshooting](#troubleshooting) section
- Run `make help` to see all available commands
- Check container logs: `make logs`
- Ask your team lead

---

**Happy coding! 🚀**

---

*Last Updated: 2026-06-08*
*For the latest updates, refer to [DOCKER.md](DOCKER.md) and [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md)*
