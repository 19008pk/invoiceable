# 👋 Welcome to Invoiceable - Developer Onboarding

Welcome to the Invoiceable development team! This document will help you get set up and productive as quickly as possible.

## ⏱️ Time Estimate: 15-30 minutes

This complete onboarding process should take about 15-30 minutes depending on your system and internet speed.

---

## 📚 What You'll Learn

After following this guide, you'll be able to:
- ✅ Run the Invoiceable application locally using Docker
- ✅ Access the API at `http://api.laravel`
- ✅ Manage the database via pgAdmin
- ✅ Run tests and verify code quality
- ✅ Use common development commands
- ✅ Understand the project structure

---

## 🚀 Step-by-Step Setup

### Step 1: System Requirements Check (2 minutes)

**Verify you have installed:**

```bash
# Check Docker
docker --version
# Should show: Docker version 20.10 or higher

# Check Docker Compose
docker-compose --version
# Should show: Docker Compose version 2.0 or higher

# Check Git
git --version
# Should show: git version 2.x or higher
```

**If missing any:**
- **macOS**: `brew install docker docker-compose git`
- **Windows**: Download [Docker Desktop](https://www.docker.com/products/docker-desktop)
- **Linux**: Follow [Docker installation guide](https://docs.docker.com/engine/install/)

### Step 2: Clone the Repository (1 minute)

```bash
# Clone the project
git clone <repository-url> invoiceable
cd invoiceable

# Navigate to the project directory
pwd
# You should be in: /path/to/invoiceable
```

### Step 3: Configure Hosts File (2 minutes)

The application runs at `http://api.laravel`. You need to add this to your hosts file.

#### **macOS/Linux:**

```bash
# Open hosts file
sudo nano /etc/hosts

# Add this line at the end:
127.0.0.1 api.laravel

# Save: Ctrl+X → Y → Enter
```

Or use the automated script:
```bash
sudo bash scripts/setup-hosts.sh
```

#### **Windows:**

Run as Administrator:
```powershell
scripts\setup-hosts.bat
```

Or manually:
1. Open Notepad as Administrator
2. Go to: `File → Open → C:\Windows\System32\drivers\etc\hosts`
3. Add at the end: `127.0.0.1 api.laravel`
4. Save

### Step 4: Start Docker (5-10 minutes)

This is the main setup command:

```bash
# Build images and start all services
make setup
```

This command will:
1. 🔨 Build Docker images
2. 🐳 Start all services (API, Database, Redis, Nginx, pgAdmin)
3. 📦 Install PHP dependencies
4. 🔑 Generate application key
5. 🗄️ Run database migrations
6. 👥 Create a demo tenant

**Expected output:**
```
================================
Invoiceable Docker Setup
================================

Step 1: Building Docker images...
...
Step 5: Creating initial tenant...

✓ Setup complete!

================================
Available Services:
================================
API: http://api.laravel
API (Direct): http://localhost:8000
pgAdmin: http://localhost:5050
...
```

### Step 5: Verify Installation (3 minutes)

#### Check Services Running:
```bash
# Show container status
make ps

# You should see 5 containers running:
# - invoiceable_api
# - invoiceable_postgres
# - invoiceable_redis
# - invoiceable_nginx
# - invoiceable_pgadmin
```

#### Access the Application:

1. **Open browser** and visit: `http://api.laravel`
   - You should see the Laravel welcome page ✅

2. **Check Database UI**: `http://localhost:5050`
   - Login: `admin@invoiceable.local` / `admin`
   - You should see the invoiceable database ✅

3. **View Logs** (optional):
   ```bash
   make logs
   ```

---

## 📍 Key Access Points

Once setup is complete, bookmark these URLs:

| URL | Purpose | Notes |
|-----|---------|-------|
| **http://api.laravel** | Main API | Primary development URL |
| **http://localhost:5050** | Database Admin | pgAdmin interface |
| **http://localhost:8000** | Direct API | Alternative (if nginx down) |
| **localhost:5432** | Database | For external clients |
| **localhost:6379** | Redis | For external clients |

---

## 🛠️ Essential Commands

Print this section and keep it nearby! These are your most-used commands:

```bash
# ============================================
# START & STOP
# ============================================
make up                    # Start services
make down                  # Stop services
make ps                    # Show status

# ============================================
# LOGS & DEBUGGING
# ============================================
make logs                  # View all logs (tail)
make logs-app              # View app logs only
make shell                 # Open app shell (bash)

# ============================================
# DEVELOPMENT
# ============================================
make migrate               # Run migrations
make seed                  # Seed database
make test                  # Run all tests
make lint                  # Check code style
make lint-fix              # Fix code style

# ============================================
# DATABASE
# ============================================
make migrate-fresh         # Reset database
make tenant-create         # Create new tenant

# ============================================
# HELP
# ============================================
make help                  # Show all commands
make status                # Show access URLs
```

---

## 📖 Documentation (Read These Later)

Once you're up and running, read these to deepen your knowledge:

### Quick Reference (5 minutes)
- **[DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md)** - Command cheat sheet

### Complete Guide (20 minutes)
- **[DOCKER-README.md](DOCKER-README.md)** - Full setup & development guide

### Deep Dive (30+ minutes)
- **[DOCKER.md](DOCKER.md)** - Advanced configuration & troubleshooting
- **[00-FRD.md](00-FRD.md)** - Product requirements
- **[03-system-architecture.md](03-system-architecture.md)** - Architecture overview

---

## ⚠️ Common Issues & Quick Fixes

### Issue: `api.laravel` not found

**Symptom**: Browser shows "Cannot find api.laravel"

**Fix**:
```bash
# Verify hosts file has the entry
cat /etc/hosts | grep api.laravel           # macOS/Linux
type C:\Windows\System32\drivers\etc\hosts  # Windows (show file)

# If not there, add it:
sudo bash scripts/setup-hosts.sh  # macOS/Linux
scripts\setup-hosts.bat            # Windows (as Administrator)
```

### Issue: Containers won't start

**Symptom**: `docker-compose ps` shows containers exited/unhealthy

**Fix**:
```bash
# View detailed logs
make logs

# Rebuild and restart
make clean
make setup
```

### Issue: Port already in use

**Symptom**: Error about port 80, 5432, or 6379 in use

**Fix**:
```bash
# Find what's using the port (macOS/Linux)
lsof -i :80      # Port 80
lsof -i :5432    # Port 5432

# For Windows:
netstat -ano | findstr :80

# Kill the process or use different ports in docker-compose.yml
```

### Issue: Migrations failed

**Symptom**: Error about tables not existing

**Fix**:
```bash
# Run migrations
make migrate

# Or reset everything
make migrate-fresh
```

### More Help?
See **[DOCKER-README.md#troubleshooting](DOCKER-README.md#troubleshooting)** for detailed troubleshooting.

---

## 🎯 First Tasks

Now that you're set up, here's what to do:

### 1. **Explore the Codebase** (10 minutes)

```bash
# Open the Laravel app in your editor
cd apps/api

# Key directories to explore:
# - app/Http/Controllers/    → API endpoints
# - app/Models/              → Database models
# - routes/api.php           → API routes
# - database/migrations/     → Database schema
# - tests/                   → Test files
```

### 2. **Run Tests** (5 minutes)

```bash
# Make sure everything works
make test

# You should see all tests passing
```

### 3. **Create Your First Tenant** (5 minutes)

```bash
# Interactive tenant creation
make tenant-create

# Then follow the prompts:
# - Tenant name: MyCompany
# - Tenant slug: mycompany
# - Tenant domain: mycompany.laravel
```

### 4. **Read Key Documentation** (20 minutes)

Start with:
1. [Functional Requirements (00-FRD.md)](00-FRD.md)
2. [System Architecture (03-system-architecture.md)](03-system-architecture.md)
3. [API Specification (06-api-specification.md)](06-api-specification.md)

### 5. **Start Your First Feature**

Talk to your team lead about what to work on!

---

## 💡 Pro Tips

### 1. **Use Make Commands**
Don't memorize docker-compose commands. Use make commands instead:
```bash
make help        # Lists all available commands
```

### 2. **Watch the Logs**
Always check logs when debugging:
```bash
make logs -f     # Follow log output in real-time
```

### 3. **Use Database GUI**
Don't write SQL. Use pgAdmin:
```
http://localhost:5050
```

### 4. **Keep Code Changes Simple**
Your code changes are instantly visible (hot reload). No need to restart containers.

### 5. **Run Tests Before Commit**
Always verify your work:
```bash
make test
make lint
```

### 6. **Ask Questions**
If something isn't clear, ask! Better now than debugging later.

---

## 📞 Getting Help

### Quick Questions
- Ask in Slack/Discord: #dev or #troubleshooting
- Check: [DOCKER-README.md#troubleshooting](DOCKER-README.md#troubleshooting)

### Logs & Debugging
```bash
# See what went wrong
make logs

# See just app errors
make logs-app
```

### Documentation
- **Quick answers**: [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md)
- **How-to guides**: [DOCKER-README.md](DOCKER-README.md)
- **Deep technical**: [DOCKER.md](DOCKER.md)

---

## ✅ Onboarding Checklist

Make sure you've completed everything:

- [ ] Docker and Docker Compose installed
- [ ] Repository cloned to your machine
- [ ] Hosts file updated with `127.0.0.1 api.laravel`
- [ ] `make setup` completed successfully
- [ ] All services running (`make ps` shows 5 containers)
- [ ] Can access `http://api.laravel`
- [ ] Can access `http://localhost:5050` (pgAdmin)
- [ ] Tests passing (`make test`)
- [ ] Have read [DOCKER-README.md](DOCKER-README.md)
- [ ] Know where to find documentation
- [ ] Know how to ask for help

---

## 🎉 You're Ready!

Congratulations! You now have a fully functional development environment and understand how to:
- Run the application
- Access the API and database
- Run tests
- Use common development commands
- Find help when needed

### Next Steps:
1. **Read**: Start with [Functional Requirements](00-FRD.md)
2. **Explore**: Check the [API Specification](06-api-specification.md)
3. **Experiment**: Try different make commands
4. **Build**: Start working on features!

---

## 📚 All Documentation Files

Quick reference to all documentation:

| File | Purpose | Read Time |
|------|---------|-----------|
| **This file** | Onboarding guide | 15 min |
| [GETTING-STARTED.md](GETTING-STARTED.md) | Quick 5-min setup | 5 min |
| [DOCKER-README.md](DOCKER-README.md) | Complete guide | 20 min |
| [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md) | Command reference | 3 min |
| [DOCKER.md](DOCKER.md) | Advanced setup | 30 min |
| [DOCKER-FILES-GUIDE.md](DOCKER-FILES-GUIDE.md) | File structure | 10 min |
| [00-FRD.md](00-FRD.md) | Product requirements | 30 min |

---

## 📋 Quick Links

**Essential:**
- 🐳 [DOCKER-README.md](DOCKER-README.md) - Your main resource
- 📝 [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md) - Command cheatsheet
- 🔧 [Makefile](Makefile) - All commands defined

**Learning:**
- 📖 [Functional Requirements](00-FRD.md)
- 🏗️ [System Architecture](03-system-architecture.md)
- 📡 [API Specification](06-api-specification.md)

**Troubleshooting:**
- 🐛 [DOCKER-README.md#troubleshooting](DOCKER-README.md#troubleshooting)
- ❓ Ask your team lead

---

**Welcome aboard! 🚀 Happy coding!**

---

*Document Version*: 1.0  
*Last Updated*: 2026-06-08  
*For questions or updates, contact the dev team*
