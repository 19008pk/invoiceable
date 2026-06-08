# Project Structure Guide

A complete guide to the Invoiceable project directory structure and where to find things.

---

## 📁 Root Directory

The root directory contains only essential configuration and documentation files:

```
invoiceable/
├── README.md                  # Main project README (START HERE)
├── STRUCTURE.md              # This file - directory guide
├── Dockerfile                # Docker build configuration
├── docker-compose.yml        # Main Docker Compose file (development)
├── docker-compose.override.yml # Local development overrides
├── docker-compose.prod.yml   # Production Docker Compose
├── Makefile                  # Development helper commands
├── .env.example              # Environment variables template
├── apps/                     # Application code
├── docs/                     # All documentation
└── scripts/                  # Utility scripts
```

**🎯 What belongs in root?**
- Only essential configuration files (Docker, Makefile, .env)
- Main README for project overview
- No documentation files (they go in `docs/`)
- No application code (it goes in `apps/`)

---

## 📚 docs/ - Complete Documentation

All documentation is organized in the `docs/` directory:

```
docs/
├── README.md                 # Documentation index (START FOR DOCS)
│
├── setup/                    # Setup & Getting Started (5 files)
│   ├── GETTING-STARTED.md                # Quick 5-minute setup
│   ├── DEVELOPER-ONBOARDING.md           # 30-minute complete onboarding
│   ├── DEVELOPMENT-GUIDE.md              # Development workflow & tools
│   ├── WSL2-SETUP.md                     # Windows configuration
│   └── MYSQL-MIGRATION.md                # Database setup details
│
├── docker/                   # Docker Documentation (6 files)
│   ├── DOCKER-README.md                  # Complete Docker guide
│   ├── DOCKER.md                         # Docker architecture
│   ├── DOCKER-QUICK-REF.md               # Quick command reference
│   └── DOCKER-FILES-GUIDE.md             # Configuration files guide
│
├── laravel/                  # Laravel & Development (3 files)
│   ├── LARAVEL-PACKAGES.md               # Installed packages overview
│   ├── PACKAGES-SETUP.md                 # Installation verification
│   └── COMMANDS-REFERENCE.md             # Complete command reference
│
├── requirements/             # Product & Design (15 files)
│   ├── 00-FRD.md                        # Full requirements document
│   ├── 01-product-vision.md             # Product vision
│   ├── 02-functional-requirements.md    # Functional specifications
│   ├── 03-system-architecture.md        # System architecture
│   ├── 04-offline-first-design.md       # Offline-first strategy
│   ├── 05-database-design.md            # Database schema
│   ├── 06-api-specification.md          # API specification
│   ├── 07-ui-ux-requirements.md         # UI/UX design
│   ├── 08-roles-and-permissions.md      # Permission model
│   ├── 09-reporting-requirements.md     # Reporting features
│   ├── 10-security-design.md            # Security design
│   ├── 11-sync-engine-design.md         # Sync mechanism
│   ├── 12-devops-deployment.md          # Deployment strategy
│   ├── 13-development-guidelines.md     # Development guidelines
│   └── 14-roadmap.md                    # Project roadmap
│
└── guides/                   # Additional Guides (empty for future use)
```

### 📖 Documentation by Category

#### Setup & Getting Started (docs/setup/)
- **GETTING-STARTED.md** - Start here for a quick setup (5 minutes)
- **DEVELOPER-ONBOARDING.md** - Complete onboarding guide (30 minutes)
- **DEVELOPMENT-GUIDE.md** - Daily development workflows
- **WSL2-SETUP.md** - Windows-specific configuration
- **MYSQL-MIGRATION.md** - Database migration & configuration

#### Docker & DevOps (docs/docker/)
- **DOCKER-README.md** - Complete Docker setup and configuration
- **DOCKER.md** - Docker architecture and services overview
- **DOCKER-QUICK-REF.md** - Quick command reference
- **DOCKER-FILES-GUIDE.md** - Docker configuration files guide

#### Laravel Development (docs/laravel/)
- **LARAVEL-PACKAGES.md** - Description of 31+ installed packages
- **PACKAGES-SETUP.md** - Installation verification and quick start
- **COMMANDS-REFERENCE.md** - Complete artisan command reference

#### Requirements & Design (docs/requirements/)
15 documents covering all aspects of product design and development:
- Vision, requirements, and specifications
- Architecture and database design
- API, UI/UX, and security specifications
- Sync engine, deployment, and roadmap

---

## 💻 apps/ - Application Code

The actual Laravel application:

```
apps/
└── api/                      # Laravel API Application
    ├── README.md            # API-specific documentation
    ├── app/                 # Application code
    │   ├── Console/         # Artisan commands
    │   ├── Enums/          # Enumerations
    │   ├── Http/           # Controllers & middleware
    │   │   ├── Controllers/
    │   │   │   └── Api/    # API controllers
    │   │   └── Middleware/
    │   ├── Models/         # Database models
    │   ├── Services/       # Business logic
    │   ├── Providers/      # Service providers
    │   └── Utils/          # Utility classes
    │
    ├── bootstrap/          # Bootstrap files
    │   └── cache/          # Cache directory
    │
    ├── config/             # Configuration files
    │   ├── app.php
    │   ├── auth.php
    │   ├── database.php
    │   ├── cache.php
    │   ├── session.php
    │   └── ...
    │
    ├── database/           # Database files
    │   ├── migrations/      # Database migrations
    │   ├── seeders/        # Database seeders
    │   ├── factories/      # Model factories (testing)
    │   └── .gitignore
    │
    ├── public/             # Public assets
    │   ├── index.php       # Application entry point
    │   └── .htaccess
    │
    ├── resources/          # Views & assets
    │   └── views/
    │
    ├── routes/             # Route definitions
    │   ├── api.php         # API routes
    │   ├── web.php         # Web routes
    │   └── console.php     # Console routes
    │
    ├── storage/            # Runtime files
    │   ├── logs/           # Application logs
    │   ├── framework/      # Cache & sessions
    │   └── app/            # Application files
    │
    ├── tests/              # Test suite
    │   ├── Unit/           # Unit tests
    │   ├── Feature/        # Feature tests
    │   └── Pest.php        # Pest configuration
    │
    ├── artisan             # Artisan CLI entry point
    ├── composer.json       # PHP dependencies
    ├── composer.lock       # Locked dependencies
    ├── phpunit.xml         # PHPUnit configuration
    ├── pest.xml            # Pest configuration
    ├── .env                # Environment variables (local)
    ├── .env.example        # Environment template
    └── README.md          # Laravel API documentation
```

### 🔑 Key Files in apps/api/

**Entry Points:**
- `artisan` - Artisan CLI entry point
- `public/index.php` - HTTP request entry point

**Configuration:**
- `config/app.php` - Application configuration
- `config/database.php` - Database configuration
- `config/cache.php` - Cache configuration
- `.env` - Environment variables

**Application Logic:**
- `app/Http/Controllers/` - HTTP request handlers
- `app/Models/` - Database models
- `app/Services/` - Business logic
- `routes/api.php` - API endpoint definitions

**Testing:**
- `tests/Unit/` - Unit tests
- `tests/Feature/` - Feature/integration tests
- `pest.xml` - Pest test configuration

**Database:**
- `database/migrations/` - Database schema
- `database/seeders/` - Test data
- `database/factories/` - Model factories

---

## 🔧 scripts/ - Utility Scripts

Scripts for development and deployment:

```
scripts/
├── docker-setup.sh        # Docker initialization script
├── setup-hosts.sh         # Linux/macOS hosts file setup
└── setup-hosts.bat        # Windows hosts file setup
```

---

## 📋 Configuration Files

### Docker Configuration
- **Dockerfile** - Multi-stage Docker build (development & production)
- **docker-compose.yml** - Development services definition
- **docker-compose.override.yml** - Local development overrides
- **docker-compose.prod.yml** - Production services definition

### Application Configuration
- **.env.example** - Environment variables template (copy to .env)
- **Makefile** - Development helper commands
- **README.md** - Project overview
- **STRUCTURE.md** - This file

---

## 🎯 Finding Things

### "Where do I find X?"

**Setup instructions?**
→ `docs/setup/GETTING-STARTED.md`

**How to run tests?**
→ `docs/laravel/COMMANDS-REFERENCE.md`

**Docker problems?**
→ `docs/docker/DOCKER-README.md`

**API routes?**
→ `apps/api/routes/api.php`

**Database schema?**
→ `apps/api/database/migrations/`

**Models?**
→ `apps/api/app/Models/`

**Controllers?**
→ `apps/api/app/Http/Controllers/Api/`

**Tests?**
→ `apps/api/tests/`

**Configuration?**
→ `apps/api/config/`

**Environment variables?**
→ `apps/api/.env` (local) or `.env.example` (template)

**Installed packages?**
→ `docs/laravel/LARAVEL-PACKAGES.md`

**Product requirements?**
→ `docs/requirements/00-FRD.md`

**System architecture?**
→ `docs/requirements/03-system-architecture.md`

---

## 🗂️ Directory Size Reference

```
invoiceable/
├── apps/api/           ~500MB (with vendor & node_modules)
├── docs/               ~2MB (30 markdown files)
├── scripts/            <1MB
├── Dockerfile          1.3KB
├── docker-compose*.yml ~5KB
├── Makefile            3.3KB
└── README.md           13KB
```

---

## 📖 Documentation Access Paths

### From Root
```
README.md              # Start here
docs/                  # All documentation
docs/README.md         # Documentation index
docs/setup/            # Setup guides
docs/docker/           # Docker guides
docs/laravel/          # Development guides
docs/requirements/     # Product specs
```

### From docs/
```
docs/README.md         # Documentation index
docs/setup/            # Setup (5 files)
docs/docker/           # Docker (6 files)
docs/laravel/          # Laravel (3 files)
docs/requirements/     # Requirements (15 files)
```

### From apps/api/
```
README.md              # API documentation
../docs/               # Project documentation
```

---

## 📝 File Organization Principles

### Root Directory
- ✅ Only essential configuration files
- ✅ Main README for overview
- ✅ Docker & Makefile for development
- ❌ No documentation files
- ❌ No application code

### docs/ Directory
- ✅ All documentation organized by category
- ✅ Setup guides in docs/setup/
- ✅ Docker guides in docs/docker/
- ✅ Development guides in docs/laravel/
- ✅ Requirements in docs/requirements/
- ✅ Each file has clear purpose

### apps/ Directory
- ✅ Application code isolated
- ✅ Clear separation of concerns
- ✅ Standard Laravel structure
- ✅ Tests co-located with code

---

## 🔄 How to Navigate

### For New Developers
1. Start: `README.md`
2. Setup: `docs/setup/GETTING-STARTED.md`
3. Onboarding: `docs/setup/DEVELOPER-ONBOARDING.md`
4. Development: `docs/setup/DEVELOPMENT-GUIDE.md`
5. Commands: `docs/laravel/COMMANDS-REFERENCE.md`

### For Project Managers
1. Vision: `docs/requirements/01-product-vision.md`
2. Requirements: `docs/requirements/02-functional-requirements.md`
3. Roadmap: `docs/requirements/14-roadmap.md`
4. Specs: `docs/requirements/06-api-specification.md`

### For DevOps
1. Docker: `docs/docker/DOCKER-README.md`
2. Deployment: `docs/requirements/12-devops-deployment.md`
3. Config: `docker-compose.prod.yml`

---

## ✅ Benefits of This Structure

- **Clean Root**: Only essential files at root
- **Organized Docs**: Easy to find documentation
- **Clear Hierarchy**: Logical grouping of files
- **Scalable**: Room for growth
- **Role-Based**: Easy navigation by role
- **Maintainable**: Clear intent for each file
- **Version Control**: Clear structure in git
- **Cross-Referenced**: Easy linking between docs

---

## 📊 Summary

| Category | Location | Files | Purpose |
|----------|----------|-------|---------|
| Setup | docs/setup/ | 5 | Getting started & onboarding |
| Docker | docs/docker/ | 6 | Docker setup & configuration |
| Laravel | docs/laravel/ | 3 | Development tools & commands |
| Requirements | docs/requirements/ | 15 | Product specs & design |
| Application | apps/api/ | ~50 | Laravel API code |
| Configuration | Root | 7 | Essential config files |
| Scripts | scripts/ | 3 | Utility scripts |
| **Total** | **Root + docs** | **30 docs** | **~225 pages** |

---

**Last Updated**: 2026-06-08  
**Structure Version**: 1.0  
**Status**: Complete & Organized ✅
