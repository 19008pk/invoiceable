# Invoiceable - Complete Development Guide

Welcome to the Invoiceable development environment! This guide helps you navigate all the tools and resources available for development, testing, and debugging.

---

## 📚 Documentation Overview

### Quick Start Documents

1. **[GETTING-STARTED.md](./GETTING-STARTED.md)** - 5-minute setup
   - Prerequisites
   - Quick installation steps
   - Running the application
   - Basic troubleshooting

2. **[PACKAGES-SETUP.md](./PACKAGES-SETUP.md)** - Installation Status & Quick Guides
   - What's installed
   - Quick command reference
   - Verification status
   - Development workflow

3. **[COMMANDS-REFERENCE.md](./COMMANDS-REFERENCE.md)** - Complete Command Index
   - Testing commands
   - Debugging commands
   - Database commands
   - All available artisan commands

### Detailed Guides

4. **[LARAVEL-PACKAGES.md](./LARAVEL-PACKAGES.md)** - Package Documentation
   - Detailed description of each package
   - Features and capabilities
   - Setup instructions
   - Example usage

5. **[DOCKER-README.md](./DOCKER-README.md)** - Docker Setup & Architecture
   - Docker services overview
   - Environment configuration
   - Volume management
   - Troubleshooting Docker issues

6. **[DEVELOPER-ONBOARDING.md](./DEVELOPER-ONBOARDING.md)** - New Developer Onboarding
   - System requirements
   - Step-by-step setup
   - Project structure
   - Common workflows

7. **[MYSQL-MIGRATION.md](./MYSQL-MIGRATION.md)** - Database Configuration
   - PostgreSQL to MySQL migration details
   - Database structure
   - Credentials and ports
   - Verification steps

8. **[WSL2-SETUP.md](./WSL2-SETUP.md)** - Windows Subsystem for Linux
   - WSL2 specific setup
   - Port configuration
   - Network configuration
   - Windows-specific issues

---

## 🚀 Getting Started in 5 Minutes

### Prerequisites
- Docker & Docker Compose
- Git
- 2GB+ available RAM

### Setup Steps

```bash
# 1. Clone the repository
git clone <repo-url>
cd invoiceable

# 2. Start Docker services
docker-compose up -d

# 3. Install dependencies
docker-compose exec -T app composer install

# 4. Generate app key
docker-compose exec -T app php artisan key:generate

# 5. Run migrations
docker-compose exec -T app php artisan migrate

# 6. Access the API
curl http://localhost:8000/api/v1/health
```

### Access Points
- **API**: http://localhost:8000
- **Telescope**: http://localhost:8000/telescope
- **Pulse**: http://localhost:8000/pulse
- **Horizon**: http://localhost:8000/horizon
- **phpMyAdmin**: http://localhost:5050
- **MySQL**: localhost:3307
- **Redis**: localhost:6381

---

## 🛠️ Available Tools

### Debugging & Monitoring

#### Laravel Telescope
Real-time application monitoring dashboard
- **Purpose**: Request/response inspection, query monitoring, cache tracking
- **Access**: http://localhost:8000/telescope
- **Command**: `php artisan telescope:clear` (clear data)

#### Laravel Pulse
Real-time application metrics
- **Purpose**: Performance monitoring, slow request detection, health status
- **Access**: http://localhost:8000/pulse
- **Command**: `php artisan pulse:check` (health check)

#### Laravel Horizon
Queue monitoring dashboard
- **Purpose**: Queue job tracking, retry management, performance metrics
- **Access**: http://localhost:8000/horizon
- **Command**: `php artisan horizon` (start daemon)

#### Pail
Real-time log viewer
- **Purpose**: Live log monitoring
- **Command**: `php artisan pail` (view logs in real-time)

#### Tinker
Interactive REPL shell
- **Purpose**: Code experimentation, data testing
- **Command**: `php artisan tinker`

### Testing Frameworks

#### Pest
Modern PHP testing framework
- **Purpose**: Unit and feature testing with elegant syntax
- **Commands**:
  ```bash
  php artisan test                    # Run all tests
  php artisan test --watch            # Auto-rerun on changes
  php artisan test --coverage         # With coverage report
  php artisan test --mutate           # Verify test quality
  ```

#### Laravel Dusk
Browser automation testing
- **Purpose**: End-to-end testing with real browser
- **Commands**:
  ```bash
  php artisan dusk:install            # Set up Dusk
  php artisan dusk                    # Run browser tests
  php artisan dusk --screenshots      # With screenshots
  ```

### Development Tools

#### Laravel IDE Helper
IDE autocomplete support
- **Purpose**: Better IDE integration and code hints
- **Commands**:
  ```bash
  php artisan ide-helper:generate     # Generate helpers
  php artisan ide-helper:models       # Model hints
  php artisan ide-helper:meta         # Meta information
  ```

#### Laravel Pint
Code formatter
- **Purpose**: Enforce code style consistency
- **Commands**:
  ```bash
  ./vendor/bin/pint                   # Format all files
  ./vendor/bin/pint app/Models        # Format directory
  ./vendor/bin/pint app/Models/User.php  # Format file
  ```

---

## 📝 Common Development Workflows

### Writing and Running Tests

**1. Create a new test:**
```bash
docker-compose exec -T app php artisan make:test InvoiceTest
```

**2. Write test using Pest:**
```php
// tests/Feature/InvoiceTest.php
test('can create invoice', function () {
    $response = $this->post('/api/v1/invoices', [
        'number' => '2024-001',
        'amount' => 100.00,
    ]);

    expect($response->status())->toBe(201);
    expect($response->json('data.number'))->toBe('2024-001');
});
```

**3. Run tests:**
```bash
docker-compose exec -T app php artisan test
docker-compose exec -T app php artisan test --watch  # Auto-rerun
docker-compose exec -T app php artisan test --coverage  # With coverage
```

### Debugging a Problem

**1. View logs in real-time:**
```bash
docker-compose exec app php artisan pail
```

**2. Check requests in Telescope:**
```
http://localhost:8000/telescope
```

**3. Use Tinker to test code:**
```bash
docker-compose exec app php artisan tinker
>>> $model = App\Models\Tenant::find(1);
>>> $model->name
```

**4. Check database state:**
```
http://localhost:5050  # phpMyAdmin
# Login: invoiceable / invoiceable
```

### Building New Features

**1. Create model with migration:**
```bash
docker-compose exec -T app php artisan make:model Invoice -m
```

**2. Add migration logic:**
```php
// database/migrations/xxxx_create_invoices_table.php
Schema::create('invoices', function (Blueprint $table) {
    $table->id();
    $table->string('number')->unique();
    $table->decimal('amount', 10, 2);
    $table->timestamps();
});
```

**3. Run migration:**
```bash
docker-compose exec -T app php artisan migrate
```

**4. Test the feature:**
```bash
docker-compose exec -T app php artisan make:test InvoiceTest
docker-compose exec -T app php artisan test --watch
```

---

## 📊 Architecture Overview

### Multi-Tenant System

```
Central Database (MySQL)
├── Tenants (tenant metadata)
├── TenantUsers (user-tenant relationships)
├── TenantSettings (configuration per tenant)
└── TenantDomains (domain mapping)

Per-Tenant Databases
├── Database 1 (Tenant A)
├── Database 2 (Tenant B)
└── Database N (Tenant N)

Shared Services
├── Redis (Cache, Sessions, Queues)
├── MySQL (Central)
└── Laravel API
```

### Technology Stack

```
Backend
├── Laravel 13
├── PHP 8.4
├── MySQL 8.4
└── Redis 7

Development
├── Pest (Testing)
├── Dusk (Browser Testing)
├── Telescope (Debugging)
├── Horizon (Queue Monitoring)
└── Pulse (Metrics)

DevOps
├── Docker
├── Docker Compose
└── Docker Multi-stage Build
```

---

## 🔧 Troubleshooting

### Tests Failing

**Check database:**
```bash
docker-compose exec -T app php artisan migrate --fresh
```

**Check migrations status:**
```bash
docker-compose exec -T app php artisan migrate:status
```

### Cannot Connect to Database

**Check MySQL is running:**
```bash
docker-compose ps mysql
```

**Test connection:**
```bash
docker-compose exec mysql mysqladmin -u invoiceable -p'invoiceable' ping
```

**Check connection details:**
```bash
docker-compose logs mysql | tail -20
```

### Redis Issues

**Check Redis is running:**
```bash
docker-compose ps redis
```

**Test connection:**
```bash
docker-compose exec redis redis-cli ping
```

### Application Crashes

**Check logs:**
```bash
docker-compose logs -f app
```

**Restart application:**
```bash
docker-compose restart app
```

**Full reset (careful!):**
```bash
docker-compose down -v
docker-compose up -d
docker-compose exec -T app php artisan migrate
```

---

## 📖 Documentation References

| Document | Purpose | When to Read |
|----------|---------|--------------|
| GETTING-STARTED.md | Quick setup | First time setup |
| PACKAGES-SETUP.md | Installation status | After installing packages |
| COMMANDS-REFERENCE.md | All commands | Need a specific command |
| LARAVEL-PACKAGES.md | Package details | Understanding a tool |
| DOCKER-README.md | Docker setup | Docker-related issues |
| DEVELOPER-ONBOARDING.md | Full onboarding | New developer |
| MYSQL-MIGRATION.md | Database config | Database issues |
| WSL2-SETUP.md | Windows setup | Using WSL2 |

---

## 🎯 Recommended Development Flow

### Daily Development

1. **Morning**: Start Docker services
   ```bash
   docker-compose up -d
   ```

2. **During Development**: 
   - Watch tests: `php artisan test --watch`
   - Monitor logs: `php artisan pail`
   - Check code style: `./vendor/bin/pint --diff`

3. **Before Commit**:
   ```bash
   ./vendor/bin/pint              # Format code
   php artisan test               # Run tests
   php artisan test --coverage    # Check coverage
   ```

4. **After Work**: Stop services
   ```bash
   docker-compose down
   ```

### Weekly Tasks

- Review slow queries in Telescope
- Check queue job success rate in Horizon
- Review failed tests and improve coverage
- Update IDE helpers: `php artisan ide-helper:generate`

### Monthly Tasks

- Prune old Telescope data: `php artisan telescope:prune`
- Review Pulse metrics for performance trends
- Update dependencies: `composer update`
- Check for deprecated code

---

## ✅ Verification Checklist

After setup, verify everything works:

- [ ] Docker services running: `docker-compose ps`
- [ ] API responding: `curl http://localhost:8000/api/v1/health`
- [ ] Database connected: phpMyAdmin at http://localhost:5050
- [ ] Tests passing: `php artisan test`
- [ ] Telescope accessible: http://localhost:8000/telescope
- [ ] Pulse accessible: http://localhost:8000/pulse
- [ ] Horizon accessible: http://localhost:8000/horizon
- [ ] IDE helpers generated: `php artisan ide-helper:generate`

---

## 💡 Pro Tips

1. **Use Tinker for quick tests**: `php artisan tinker`
2. **Watch tests while developing**: `php artisan test --watch`
3. **Format code automatically**: `./vendor/bin/pint`
4. **Monitor logs in real-time**: `php artisan pail`
5. **Check database with phpMyAdmin**: http://localhost:5050
6. **Use Telescope for request debugging**: http://localhost:8000/telescope
7. **Run tests in parallel**: `php artisan test --parallel`
8. **Generate coverage reports**: `php artisan test --coverage`

---

## 🆘 Getting Help

### Resources

- [Laravel Documentation](https://laravel.com/docs)
- [Pest Documentation](https://pestphp.com)
- [Docker Documentation](https://docs.docker.com)

### Local Help

- Check COMMANDS-REFERENCE.md for command syntax
- Read LARAVEL-PACKAGES.md for package details
- View DOCKER-README.md for Docker issues
- Check error logs: `docker-compose logs app`

### Common Issues

- **Port already in use**: Change port in docker-compose.yml
- **Permission denied**: Run `chmod -R 775 storage bootstrap/cache`
- **Database connection failed**: Check credentials in .env
- **Tests failing**: Run `php artisan migrate --fresh`

---

## 📅 Installation Information

- **Installation Date**: 2026-06-08
- **PHP Version**: 8.4
- **Laravel Version**: 13.8
- **MySQL Version**: 8.4
- **Redis Version**: 7
- **Total Packages**: 31 (including dependencies)

---

**Last Updated**: 2026-06-08  
**Status**: ✅ Complete & Verified  
**Ready for Development**: Yes
