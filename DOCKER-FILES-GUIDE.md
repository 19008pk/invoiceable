# 📚 Docker Documentation & Configuration Guide

This document describes all Docker-related files and documentation created for the Invoiceable project.

## 📖 Documentation Files

### For New Developers ⭐
Start here if you're new to the project:

| File | Purpose | Read Time |
|------|---------|-----------|
| **[GETTING-STARTED.md](GETTING-STARTED.md)** | Quick 5-minute setup guide | 5 min |
| **[DOCKER-README.md](DOCKER-README.md)** | Complete development guide (comprehensive) | 20 min |
| **[DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md)** | Command reference card | 3 min |

### For Advanced Users
Deep dive into Docker configuration:

| File | Purpose | Details |
|------|---------|---------|
| **[DOCKER.md](DOCKER.md)** | Detailed Docker guide with troubleshooting | Installation, all commands, production setup |
| **[DOCKER-SETUP-SUMMARY.md](DOCKER-SETUP-SUMMARY.md)** | Setup overview and architecture | What was created, how to use it |

### This File
| File | Purpose |
|------|---------|
| **[DOCKER-FILES-GUIDE.md](DOCKER-FILES-GUIDE.md)** | Directory of all Docker files (you are here) |

---

## 🐳 Docker Configuration Files

### Core Files

```
Dockerfile                          # Multi-stage build (dev & prod targets)
├─ Base Stage
│  ├─ PHP 8.3 FPM
│  ├─ System dependencies
│  ├─ PHP extensions (pdo, pgsql, mysql)
│  ├─ Composer
│  └─ Dependencies installation
├─ Development Stage (FROM base)
│  ├─ Development tools (xdebug, etc)
│  ├─ npm, node
│  └─ Development dependencies
└─ Production Stage (FROM base)
   └─ Minimal production image

docker-compose.yml                  # Main development services
├─ app (Laravel API)
├─ postgres (Database)
├─ redis (Cache/Session)
├─ nginx (Web Server)
└─ pgadmin (DB Management UI)

docker-compose.override.yml         # Local development overrides
├─ Debug settings
├─ Volume mounts
├─ Port mappings
└─ Environment overrides

docker-compose.prod.yml             # Production configuration
├─ Production image targets
├─ Nginx with SSL
├─ Database only
└─ Redis with password

.dockerignore                       # Build optimization
├─ node_modules
├─ vendor
├─ .git
├─ logs
└─ cache directories
```

### Nginx Configuration

```
docker/nginx/
├─ nginx.conf                       # Main Nginx configuration
│  ├─ Worker processes
│  ├─ Gzip compression
│  ├─ Security headers
│  └─ Performance settings
├─ conf.d/
│  ├─ dev.conf                      # Development (api.laravel)
│  │  ├─ Upstream to app:8000
│  │  ├─ Reverse proxy setup
│  │  └─ Hot reload enabled
│  └─ default.conf                  # Production (PHP-FPM)
│     ├─ FastCGI setup
│     ├─ SSL/TLS config
│     └─ Production optimization
```

---

## 🔧 Setup & Automation Scripts

### Setup Scripts

```
scripts/
├─ docker-setup.sh                  # Main setup script
│  ├─ Builds Docker images
│  ├─ Starts all services
│  ├─ Runs migrations
│  ├─ Creates demo tenant
│  └─ Shows access URLs
│
├─ setup-hosts.sh                   # Hosts file setup (Unix)
│  ├─ Adds 127.0.0.1 api.laravel
│  ├─ Flushes DNS cache
│  ├─ Works on macOS/Linux
│  └─ Requires sudo
│
├─ setup-hosts.bat                  # Hosts file setup (Windows)
│  ├─ Adds hosts entry
│  ├─ Requires Administrator
│  └─ User-friendly prompts
│
└─ docker-down.sh                   # Teardown script
   ├─ Stops containers
   └─ Removes networks
```

### Make Commands

```
Makefile                            # 30+ development commands

Quick Start:
├─ make setup                       # Full setup
├─ make up                          # Start services
├─ make down                        # Stop services
└─ make help                        # Show all commands

Development:
├─ make shell                       # App shell
├─ make logs                        # View logs
├─ make build                       # Rebuild images
└─ make ps                          # Show status

Database:
├─ make migrate                     # Run migrations
├─ make migrate-fresh               # Reset database
├─ make seed                        # Seed data
└─ make tenant-create               # Create tenant

Testing:
├─ make test                        # Run all tests
├─ make test-unit                   # Unit tests
└─ make test-feature                # Feature tests

Code Quality:
├─ make lint                        # Check style
└─ make lint-fix                    # Auto-fix style

Cleanup:
├─ make clean                       # Remove containers
└─ make clean-all                   # Complete cleanup
```

---

## 🌍 Environment Configuration

### Environment Files

```
.env.example                        # Root environment template
├─ APP_* (Application)
├─ DB_* (Database)
├─ CACHE_DRIVER (Redis)
├─ REDIS_* (Redis config)
└─ MAIL_* (Mail settings)

apps/api/.env                       # Application env (created on setup)
└─ Generated from .env.example

apps/api/.env.example               # Template for developers
├─ All required variables
├─ With comments
└─ Safe defaults
```

### Key Environment Variables

```env
# Application
APP_ENV=local                       # Environment mode
APP_DEBUG=true                      # Debug mode
APP_URL=http://api.laravel         # Base URL
APP_KEY=                            # Generated on setup

# Database (PostgreSQL)
DB_CONNECTION=pgsql                # Database type
DB_HOST=postgres                   # Docker service name
DB_PORT=5432                       # Port
DB_DATABASE=invoiceable            # Database name
DB_USERNAME=invoiceable            # Username
DB_PASSWORD=invoiceable            # Password

# Cache & Session (Redis)
CACHE_DRIVER=redis                 # Cache driver
SESSION_DRIVER=redis               # Session storage
REDIS_HOST=redis                   # Redis service name
REDIS_PORT=6379                    # Redis port
REDIS_PASSWORD=null                # Password (null = no password)

# Queue
QUEUE_CONNECTION=redis             # Queue driver
```

---

## 🐋 Service Architecture

### Docker Network: `invoiceable`

```
┌─────────────────────────────────────────┐
│   Docker Network: invoiceable (bridge)  │
├─────────────────────────────────────────┤
│                                         │
│  ┌──────────────────────────────────┐  │
│  │  app                             │  │
│  │  Laravel API Server              │  │
│  │  PHP 8.3 FPM                     │  │
│  │  Port: 8000 (internal)           │  │
│  │  Hostname: app                   │  │
│  └──────┬───────────────────────────┘  │
│         │ (proxied by nginx)            │
│  ┌──────▼───────────────────────────┐  │
│  │  nginx                           │  │
│  │  Web Server                      │  │
│  │  Port: 80 (external)             │  │
│  │  Host: api.laravel               │  │
│  └──────────────────────────────────┘  │
│                                         │
│  ┌──────────────┐  ┌──────────────┐   │
│  │  postgres    │  │  redis       │   │
│  │  Database    │  │  Cache       │   │
│  │  Port: 5432  │  │  Port: 6379  │   │
│  └──────────────┘  └──────────────┘   │
│                                         │
│  ┌──────────────┐                      │
│  │  pgadmin     │                      │
│  │  DB Admin UI │                      │
│  │  Port: 5050  │                      │
│  └──────────────┘                      │
│                                         │
└─────────────────────────────────────────┘
```

### Host Machine Access

```
Host Machine
├─ localhost:80      → nginx → app:8000 → Laravel
├─ localhost:8000    → app:8000 → Laravel (direct)
├─ localhost:5050    → pgadmin
├─ localhost:5432    → postgres
└─ localhost:6379    → redis

DNS Resolution
├─ api.laravel       → localhost (127.0.0.1)
│                      [via hosts file entry]
└─ nginx on port 80  → serves application
```

---

## 📂 Complete Directory Structure

```
invoiceable/
│
├─ 📄 Documentation
│  ├─ GETTING-STARTED.md            ⭐ Start here (5 min)
│  ├─ DOCKER-README.md              ⭐ Complete guide (20 min)
│  ├─ DOCKER-QUICK-REF.md           ⭐ Command reference
│  ├─ DOCKER.md                     Detailed guide
│  ├─ DOCKER-SETUP-SUMMARY.md       Setup overview
│  ├─ DOCKER-FILES-GUIDE.md         This file
│  ├─ README.md                     Project overview
│  └─ [project specs]               Requirements docs
│
├─ 🐳 Docker Configuration
│  ├─ Dockerfile                    Multi-stage build
│  ├─ docker-compose.yml            Dev services
│  ├─ docker-compose.override.yml   Dev overrides
│  ├─ docker-compose.prod.yml       Production
│  ├─ .dockerignore                 Build ignore
│  └─ docker/
│     └─ nginx/
│        ├─ nginx.conf              Main config
│        └─ conf.d/
│           ├─ dev.conf             Dev proxy
│           └─ default.conf         Prod fastcgi
│
├─ 🔧 Automation
│  ├─ Makefile                      30+ commands
│  ├─ .env.example                  Env template
│  └─ scripts/
│     ├─ docker-setup.sh            Main setup
│     ├─ setup-hosts.sh             Hosts (Unix)
│     ├─ setup-hosts.bat            Hosts (Windows)
│     └─ docker-down.sh             Teardown
│
├─ 💻 Application Code
│  └─ apps/api/                     Laravel API
│     ├─ app/                       Application logic
│     ├─ database/                  Migrations/seeds
│     ├─ routes/                    API routes
│     ├─ tests/                     Test suite
│     ├─ storage/                   Logs/cache
│     ├─ .env                       Generated config
│     ├─ .env.example               Template
│     ├─ composer.json              PHP dependencies
│     └─ package.json               JS dependencies
│
└─ 📚 Project Documentation
   ├─ FRD.md                        Functional requirements
   ├─ 01-product-vision.md          Product vision
   ├─ 02-functional-requirements.md
   ├─ 03-system-architecture.md
   └─ [more specs]                  Architecture docs
```

---

## 🚀 Usage Paths

### For New Developers
```
1. Read: GETTING-STARTED.md        (5 min)
2. Run: make setup                 (5 min)
3. Visit: http://api.laravel       (verify)
4. Read: DOCKER-README.md          (20 min)
5. Start coding!
```

### For Experienced Developers
```
1. Run: make setup                 (5 min)
2. Use: make help                  (command reference)
3. Refer: DOCKER-QUICK-REF.md      (as needed)
```

### For DevOps/Deployment
```
1. Read: docker-compose.prod.yml
2. Read: DOCKER.md (production section)
3. Customize: docker/nginx/ configs
4. Deploy: Using docker-compose.prod.yml
```

---

## 📊 Configuration Summary

### Services Provided
| Service | Technology | Port | Purpose |
|---------|-----------|------|---------|
| app | PHP 8.3 FPM | 8000 | API Server |
| nginx | Nginx | 80 | Web Server |
| postgres | PostgreSQL 17 | 5432 | Database |
| redis | Redis 7 | 6379 | Cache/Session |
| pgadmin | pgAdmin 4 | 5050 | DB Management |

### Access Points
| Service | URL | Host Entry |
|---------|-----|-----------|
| API | http://api.laravel | 127.0.0.1 api.laravel |
| pgAdmin | http://localhost:5050 | N/A |
| Database | localhost:5432 | N/A |
| Redis | localhost:6379 | N/A |

### Default Credentials
| Service | User | Password | Note |
|---------|------|----------|------|
| pgAdmin | admin@invoiceable.local | admin | Dev only |
| Database | invoiceable | invoiceable | Dev only |
| Redis | N/A | null | No auth |

---

## ✅ File Checklist

Docker Files Created:
- [x] Dockerfile (multi-stage)
- [x] docker-compose.yml
- [x] docker-compose.override.yml
- [x] docker-compose.prod.yml
- [x] .dockerignore
- [x] nginx.conf
- [x] dev.conf (api.laravel)
- [x] default.conf (production)

Scripts Created:
- [x] docker-setup.sh (main setup)
- [x] setup-hosts.sh (Unix hosts)
- [x] setup-hosts.bat (Windows hosts)
- [x] docker-down.sh (teardown)
- [x] Makefile (30+ commands)

Documentation Created:
- [x] GETTING-STARTED.md
- [x] DOCKER-README.md
- [x] DOCKER-QUICK-REF.md
- [x] DOCKER.md
- [x] DOCKER-SETUP-SUMMARY.md
- [x] DOCKER-FILES-GUIDE.md (this file)

Environment Files:
- [x] .env.example (root)
- [x] apps/api/.env.example

---

## 🔗 Related Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [Docker Documentation](https://docs.docker.com/)
- [Docker Compose Reference](https://docs.docker.com/compose/compose-file/)
- [PostgreSQL Documentation](https://www.postgresql.org/docs/)
- [Redis Documentation](https://redis.io/documentation)
- [Nginx Documentation](https://nginx.org/en/docs/)

---

## 📞 Quick Help

**Something not working?**
1. Check: [DOCKER-README.md#troubleshooting](DOCKER-README.md#troubleshooting)
2. Run: `make logs`
3. Ask: Team lead or check project wiki

**Need a command?**
1. Run: `make help`
2. Check: [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md)

**Want to learn more?**
1. Read: [DOCKER.md](DOCKER.md)
2. Explore: Source code comments
3. Experiment: Try different make commands

---

**Last Updated**: 2026-06-08
**Version**: 1.0
**Status**: ✅ Complete
