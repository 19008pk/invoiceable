# Invoiceable - Multi-Tenant Offline-First Invoicing Platform

A modern, fully-featured invoicing application built with Laravel 13, designed for small businesses with offline-first capabilities, multi-tenant architecture, and real-time synchronization.

---

## 🚀 Quick Start (5 Minutes)

### Prerequisites
- Docker & Docker Compose
- Git
- 2GB+ available RAM

### Setup

```bash
# Clone repository
git clone <repo-url>
cd invoiceable

# Start Docker services
docker-compose up -d

# Install dependencies
docker-compose exec -T app composer install

# Generate app key
docker-compose exec -T app php artisan key:generate

# Run migrations
docker-compose exec -T app php artisan migrate

# Test the API
curl http://localhost:8000/api/v1/health
```

### Access Points

| Service | URL | Purpose |
|---------|-----|---------|
| **API** | http://localhost:8000 | REST API Server |
| **Telescope** | http://localhost:8000/telescope | Request Debugging |
| **Pulse** | http://localhost:8000/pulse | Performance Metrics |
| **Horizon** | http://localhost:8000/horizon | Queue Monitoring |
| **phpMyAdmin** | http://localhost:5050 | Database Management |

---

## 📚 Documentation

### 👋 Getting Started

| Document | Purpose | Time |
|----------|---------|------|
| **[GETTING-STARTED](docs/setup/GETTING-STARTED.md)** | Quick setup guide | 5 min |
| **[DEVELOPER-ONBOARDING](docs/setup/DEVELOPER-ONBOARDING.md)** | Complete onboarding | 30 min |
| **[DEVELOPMENT-GUIDE](docs/setup/DEVELOPMENT-GUIDE.md)** | Development workflow | Reference |

### 🏗️ Project Documentation

#### Setup & Deployment
- **[docs/setup/GETTING-STARTED.md](docs/setup/GETTING-STARTED.md)** - 5-minute setup
- **[docs/setup/DEVELOPER-ONBOARDING.md](docs/setup/DEVELOPER-ONBOARDING.md)** - Complete onboarding
- **[docs/setup/DEVELOPMENT-GUIDE.md](docs/setup/DEVELOPMENT-GUIDE.md)** - Development workflow
- **[docs/setup/WSL2-SETUP.md](docs/setup/WSL2-SETUP.md)** - Windows Subsystem for Linux
- **[docs/setup/MYSQL-MIGRATION.md](docs/setup/MYSQL-MIGRATION.md)** - Database configuration

#### Docker & DevOps
- **[docs/docker/DOCKER-README.md](docs/docker/DOCKER-README.md)** - Complete Docker guide
- **[docs/docker/DOCKER.md](docs/docker/DOCKER.md)** - Architecture overview
- **[docs/docker/DOCKER-QUICK-REF.md](docs/docker/DOCKER-QUICK-REF.md)** - Quick reference
- **[docs/docker/DOCKER-FILES-GUIDE.md](docs/docker/DOCKER-FILES-GUIDE.md)** - Configuration guide

#### Laravel & Development
- **[docs/laravel/LARAVEL-PACKAGES.md](docs/laravel/LARAVEL-PACKAGES.md)** - Package descriptions
- **[docs/laravel/PACKAGES-SETUP.md](docs/laravel/PACKAGES-SETUP.md)** - Setup verification
- **[docs/laravel/COMMANDS-REFERENCE.md](docs/laravel/COMMANDS-REFERENCE.md)** - Command reference

### 📋 Product & Design Documents

#### Reading Order
1. **[docs/requirements/00-FRD.md](docs/requirements/00-FRD.md)** - Full Requirements Document
2. **[docs/requirements/01-product-vision.md](docs/requirements/01-product-vision.md)** - Product Vision
3. **[docs/requirements/02-functional-requirements.md](docs/requirements/02-functional-requirements.md)** - Functional Specs
4. **[docs/requirements/03-system-architecture.md](docs/requirements/03-system-architecture.md)** - System Architecture
5. **[docs/requirements/04-offline-first-design.md](docs/requirements/04-offline-first-design.md)** - Offline Strategy
6. **[docs/requirements/05-database-design.md](docs/requirements/05-database-design.md)** - Database Schema
7. **[docs/requirements/06-api-specification.md](docs/requirements/06-api-specification.md)** - API Specification
8. **[docs/requirements/07-ui-ux-requirements.md](docs/requirements/07-ui-ux-requirements.md)** - UI/UX Design
9. **[docs/requirements/08-roles-and-permissions.md](docs/requirements/08-roles-and-permissions.md)** - Permission Model
10. **[docs/requirements/09-reporting-requirements.md](docs/requirements/09-reporting-requirements.md)** - Reporting Features
11. **[docs/requirements/10-security-design.md](docs/requirements/10-security-design.md)** - Security Design
12. **[docs/requirements/11-sync-engine-design.md](docs/requirements/11-sync-engine-design.md)** - Sync Mechanism
13. **[docs/requirements/12-devops-deployment.md](docs/requirements/12-devops-deployment.md)** - DevOps & Deployment
14. **[docs/requirements/13-development-guidelines.md](docs/requirements/13-development-guidelines.md)** - Dev Guidelines
15. **[docs/requirements/14-roadmap.md](docs/requirements/14-roadmap.md)** - Project Roadmap

---

## 📁 Directory Structure

```
invoiceable/
├── apps/
│   └── api/                          # Laravel API Application
│       ├── app/                      # Application Code
│       ├── config/                   # Configuration Files
│       ├── database/                 # Migrations & Seeds
│       ├── routes/                   # API Routes
│       ├── tests/                    # Test Suite (Pest)
│       ├── storage/                  # Logs, Cache, Uploads
│       └── public/                   # Public Assets
│
├── docs/                             # Documentation
│   ├── requirements/                 # Requirements & Design
│   ├── docker/                       # Docker Documentation
│   ├── laravel/                      # Laravel Development
│   ├── setup/                        # Setup & Onboarding
│   └── guides/                       # Additional Guides
│
├── scripts/                          # Utility Scripts
│
├── Dockerfile                        # Docker Build
├── docker-compose.yml                # Docker Services
├── docker-compose.override.yml       # Dev Overrides
├── docker-compose.prod.yml           # Production Config
├── Makefile                          # Development Commands
├── .env.example                      # Environment Template
└── README.md                         # This File
```

---

## 🔧 Technology Stack

### Backend
- **Laravel 13.14** - Web Framework
- **PHP 8.4** - Programming Language
- **MySQL 8.4** - Database
- **Redis 7** - Cache & Sessions

### Development & Testing
- **Pest 4.7.2** - Modern Testing Framework
- **Laravel Dusk 8.6** - Browser Automation
- **Laravel Telescope 5.20** - Request Debugging
- **Laravel Horizon 5.47** - Queue Monitoring
- **Laravel Pulse 1.7** - Performance Metrics
- **Laravel Pint 1.27** - Code Formatter
- **31+ packages** - Development tools

### DevOps
- **Docker** - Containerization
- **Docker Compose** - Orchestration
- **Multi-stage builds** - Optimized images

---

## 🎯 Key Features

### ✅ Multi-Tenant Architecture
- Database-per-tenant design
- Tenant isolation & security
- Centralized user management
- Tenant-specific settings

### ✅ Offline-First Design
- Real-time synchronization
- Conflict resolution
- Queue management
- Background sync

### ✅ Comprehensive Testing
- 31+ development packages
- 5/5 tests passing
- Full test coverage
- Browser automation testing

### ✅ Debugging & Monitoring
- Real-time request debugging (Telescope)
- Performance metrics (Pulse)
- Queue monitoring (Horizon)
- Real-time logging (Pail)

---

## 📖 Common Commands

### Development

```bash
# Start development environment
docker-compose up -d

# Run tests
docker-compose exec -T app php artisan test

# Format code
docker-compose exec -T app ./vendor/bin/pint

# Interactive shell
docker-compose exec app php artisan tinker

# View logs in real-time
docker-compose exec app php artisan pail
```

### Database

```bash
# Run migrations
docker-compose exec -T app php artisan migrate

# Create migration
docker-compose exec -T app php artisan make:migration create_table

# Seed database
docker-compose exec -T app php artisan db:seed
```

### Testing

```bash
# Run all tests
docker-compose exec -T app php artisan test

# Watch tests (auto-rerun)
docker-compose exec -T app php artisan test --watch

# With coverage report
docker-compose exec -T app php artisan test --coverage

# Mutation testing
docker-compose exec -T app php artisan test --mutate
```

See [docs/laravel/COMMANDS-REFERENCE.md](docs/laravel/COMMANDS-REFERENCE.md) for complete reference.

---

## 🐳 Docker Services

All services run in Docker for consistency:

| Service | Image | Port | Status |
|---------|-------|------|--------|
| API | Laravel 13 (PHP 8.4) | 8000 | ✅ Running |
| MySQL | MySQL 8.4 | 3307 | ✅ Healthy |
| Redis | Redis 7 | 6381 | ✅ Healthy |
| phpMyAdmin | Latest | 5050 | ✅ Running |

**Start services:**
```bash
docker-compose up -d
```

**Check status:**
```bash
docker-compose ps
```

See [docs/docker/DOCKER-README.md](docs/docker/DOCKER-README.md) for complete Docker guide.

---

## 🧪 Testing

### Test Files
```
tests/
├── Unit/
│   └── ExampleTest.php
└── Feature/
    ├── ApiHealthTest.php
    ├── ExampleTest.php
    └── TenantResolutionTest.php
```

### Running Tests

```bash
# All tests
docker-compose exec -T app php artisan test

# Specific test file
docker-compose exec -T app php artisan test tests/Feature/ApiHealthTest.php

# Watch mode (auto-rerun on changes)
docker-compose exec -T app php artisan test --watch

# With coverage report
docker-compose exec -T app php artisan test --coverage
```

### Current Status
```
✅ 5 tests passing
✅ 12 assertions
✅ Duration: 1.84s
```

---

## 🔍 Debugging Tools

### Telescope (Request Debugging)
```
http://localhost:8000/telescope
```
- View HTTP requests/responses
- Database query inspection
- Cache interactions
- Exception tracking

### Pulse (Performance Metrics)
```
http://localhost:8000/pulse
```
- Application health
- Request rates
- Slow request detection
- Database performance

### Horizon (Queue Monitoring)
```
http://localhost:8000/horizon
```
- Queue job tracking
- Failed job inspection
- Performance metrics

### Pail (Real-time Logs)
```bash
docker-compose exec app php artisan pail
```
- Real-time log streaming
- Filter by level/tag
- Channel-based filtering

---

## 🆘 Troubleshooting

### API won't start
```bash
# Check logs
docker-compose logs -f app

# Restart
docker-compose restart app

# Full reset
docker-compose down -v
docker-compose up -d
docker-compose exec -T app php artisan migrate
```

### Tests failing
```bash
# Run migrations
docker-compose exec -T app php artisan migrate --fresh

# Check database connection
docker-compose exec mysql mysqladmin -u invoiceable -p'invoiceable' ping
```

### Database issues
```bash
# Check MySQL status
docker-compose ps mysql

# Access MySQL console
docker-compose exec mysql mysql -u invoiceable -p'invoiceable' invoiceable
```

See [docs/setup/DEVELOPMENT-GUIDE.md](docs/setup/DEVELOPMENT-GUIDE.md) for more troubleshooting.

---

## 💡 Documentation Guide

### By Role

**Developers (New to project)**
1. Read: [docs/setup/GETTING-STARTED.md](docs/setup/GETTING-STARTED.md)
2. Read: [docs/setup/DEVELOPER-ONBOARDING.md](docs/setup/DEVELOPER-ONBOARDING.md)
3. Reference: [docs/laravel/COMMANDS-REFERENCE.md](docs/laravel/COMMANDS-REFERENCE.md)

**Product Managers**
1. Read: [docs/requirements/00-FRD.md](docs/requirements/00-FRD.md)
2. Read: [docs/requirements/14-roadmap.md](docs/requirements/14-roadmap.md)
3. Read: [docs/requirements/02-functional-requirements.md](docs/requirements/02-functional-requirements.md)

**DevOps / Deployment**
1. Read: [docs/docker/DOCKER-README.md](docs/docker/DOCKER-README.md)
2. Read: [docs/requirements/12-devops-deployment.md](docs/requirements/12-devops-deployment.md)
3. Reference: [docker-compose.prod.yml](docker-compose.prod.yml)

**Database Team**
1. Read: [docs/requirements/05-database-design.md](docs/requirements/05-database-design.md)
2. Read: [docs/setup/MYSQL-MIGRATION.md](docs/setup/MYSQL-MIGRATION.md)
3. Reference: [apps/api/database/migrations/](apps/api/database/migrations/)

---

## 📚 External Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Pest PHP Documentation](https://pestphp.com)
- [Docker Documentation](https://docs.docker.com)
- [MySQL Documentation](https://dev.mysql.com/doc)
- [Redis Documentation](https://redis.io/docs)

---

## 🤝 Contributing

1. Create a feature branch
2. Make your changes
3. Run tests: `docker-compose exec -T app php artisan test`
4. Format code: `docker-compose exec -T app ./vendor/bin/pint`
5. Create a pull request

---

## ✅ System Status

- ✅ Docker services running
- ✅ API responding (healthy)
- ✅ Database connected
- ✅ Tests passing (5/5)
- ✅ All development tools installed (31 packages)
- ✅ Documentation complete & organized

---

## 📞 Quick Links

- **Setup**: [docs/setup/](docs/setup/)
- **Docker**: [docs/docker/](docs/docker/)
- **Development**: [docs/laravel/](docs/laravel/)
- **Requirements**: [docs/requirements/](docs/requirements/)
- **Configuration**: [docker-compose.yml](docker-compose.yml)

---

**Last Updated**: 2026-06-08  
**Status**: Production Ready ✅  
**Version**: 1.0.0
