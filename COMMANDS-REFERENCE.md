# Laravel Commands Reference Guide

## Quick Command Index

### 🧪 Testing Commands
- [Pest Testing](#pest-testing)
- [Browser Testing (Dusk)](#browser-testing-dusk)
- [Test Creation](#test-creation)

### 🔍 Debugging & Monitoring
- [Telescope](#telescope)
- [Pulse](#pulse)
- [Horizon](#horizon)
- [Pail (Logs)](#pail-logs)
- [Tinker (REPL)](#tinker-repl)

### 🛠️ Development Tools
- [IDE Helper](#ide-helper)
- [Code Formatting (Pint)](#code-formatting-pint)
- [Database](#database)

---

## 🧪 Testing Commands

### Pest Testing

**Run all tests**
```bash
docker-compose exec -T app php artisan test
```

**Run specific test file**
```bash
docker-compose exec -T app php artisan test tests/Feature/ApiHealthTest.php
```

**Run specific test method**
```bash
docker-compose exec -T app php artisan test tests/Feature/ApiHealthTest.php --filter=api_health_endpoint
```

**Run tests with coverage report**
```bash
docker-compose exec -T app php artisan test --coverage
```

**Run tests with coverage as HTML**
```bash
docker-compose exec -T app php artisan test --coverage --coverage-report-html=./coverage
```

**Run tests with coverage as XML**
```bash
docker-compose exec -T app php artisan test --coverage --coverage-report-xml=./coverage.xml
```

**Run tests in watch mode (auto-rerun on changes)**
```bash
docker-compose exec -T app php artisan test --watch
```

**Run tests in parallel (faster)**
```bash
docker-compose exec -T app php artisan test --parallel
```

**Run tests with mutation testing (verify test quality)**
```bash
docker-compose exec -T app php artisan test --mutate
```

**List all tests**
```bash
docker-compose exec -T app php artisan test --list-tests
```

**Run specific test group**
```bash
docker-compose exec -T app php artisan test --group=unit
```

**Run tests for specific suite**
```bash
docker-compose exec -T app php artisan test --testsuite=Unit
```

---

## 🌐 Browser Testing (Dusk)

**Install Dusk**
```bash
docker-compose exec -T app php artisan dusk:install
```

**Run all Dusk tests**
```bash
docker-compose exec -T app php artisan dusk
```

**Run specific Dusk test**
```bash
docker-compose exec -T app php artisan dusk tests/Browser/LoginTest.php
```

**Run Dusk tests with screenshots**
```bash
docker-compose exec -T app php artisan dusk --screenshots
```

**Run Dusk tests with screenshots on failure only**
```bash
docker-compose exec -T app php artisan dusk --screenshots-on-failure
```

**Create new Dusk test**
```bash
docker-compose exec -T app php artisan dusk:make InvoiceTest
```

---

## 📝 Test Creation

**Create feature test**
```bash
docker-compose exec -T app php artisan make:test InvoiceTest
```

**Create unit test**
```bash
docker-compose exec -T app php artisan make:test UserTest --unit
```

**Create test with specified class**
```bash
docker-compose exec -T app php artisan make:test TenantTest --class=TenantControllerTest
```

**Create browser test (Dusk)**
```bash
docker-compose exec -T app php artisan dusk:make PaymentProcessTest
```

---

## 🔍 Debugging & Monitoring

### Telescope

**Access Telescope Dashboard**
```
http://localhost:8000/telescope
```

**View all requests**
```bash
curl http://localhost:8000/telescope/api/requests
```

**View specific request details**
```bash
curl http://localhost:8000/telescope/api/requests/{id}
```

**Clear Telescope data**
```bash
docker-compose exec -T app php artisan telescope:clear
```

**Telescope prune (delete old entries)**
```bash
docker-compose exec -T app php artisan telescope:prune
```

**Configure Telescope**
See `config/telescope.php`

---

### Pulse

**Access Pulse Dashboard**
```
http://localhost:8000/pulse
```

**Restart Pulse**
```bash
docker-compose exec -T app php artisan pulse:restart
```

**Clear Pulse cache**
```bash
docker-compose exec -T app php artisan pulse:clear
```

**Purge all Pulse data**
```bash
docker-compose exec -T app php artisan pulse:purge
```

**Check Pulse health**
```bash
docker-compose exec -T app php artisan pulse:check
```

**Configure Pulse**
See `config/pulse.php`

---

### Horizon

**Access Horizon Dashboard**
```
http://localhost:8000/horizon
```

**Start Horizon**
```bash
docker-compose exec app php artisan horizon
```

**Install Horizon**
```bash
docker-compose exec -T app php artisan horizon:install
```

**Publish Horizon assets**
```bash
docker-compose exec -T app php artisan vendor:publish --tag=horizon-assets
```

**Configure Horizon**
See `config/horizon.php`

**Deploy Horizon**
```bash
docker-compose exec -T app php artisan horizon:continue
```

**Pause Horizon**
```bash
docker-compose exec -T app php artisan horizon:pause-supervisor
```

**Resume Horizon**
```bash
docker-compose exec -T app php artisan horizon:resume-supervisor
```

---

### Pail (Logs)

**View logs in real-time**
```bash
docker-compose exec app php artisan pail
```

**Filter logs by level**
```bash
docker-compose exec app php artisan pail --level=error
docker-compose exec app php artisan pail --level=warning
docker-compose exec app php artisan pail --level=debug
```

**Filter logs by tag**
```bash
docker-compose exec app php artisan pail --filter=query
docker-compose exec app php artisan pail --filter=notification
```

**Filter by channel**
```bash
docker-compose exec app php artisan pail --channel=single
```

**Show logs with full details**
```bash
docker-compose exec app php artisan pail --verbose
```

**Timeout after N seconds**
```bash
docker-compose exec app php artisan pail --timeout=30
```

---

### Tinker (REPL)

**Start interactive shell**
```bash
docker-compose exec app php artisan tinker
```

**Common Tinker commands**
```php
// Inside tinker prompt
>>> App\Models\User::all()
>>> App\Models\User::count()
>>> $user = new App\Models\User()
>>> $user->name = 'John'
>>> $user->save()
>>> App\Models\User::where('name', 'John')->first()
>>> exit
```

---

## 🛠️ Development Tools

### IDE Helper

**Generate IDE helper files**
```bash
docker-compose exec -T app php artisan ide-helper:generate
```

**Generate model hints**
```bash
docker-compose exec -T app php artisan ide-helper:models
```

**Generate meta information**
```bash
docker-compose exec -T app php artisan ide-helper:meta
```

**Generate all helpers**
```bash
docker-compose exec -T app php artisan ide-helper:all
```

**Update docblocks**
```bash
docker-compose exec -T app php artisan ide-helper:models --write
```

---

### Code Formatting (Pint)

**Format entire codebase**
```bash
docker-compose exec -T app ./vendor/bin/pint
```

**Format specific file**
```bash
docker-compose exec -T app ./vendor/bin/pint app/Models/User.php
```

**Format specific directory**
```bash
docker-compose exec -T app ./vendor/bin/pint app/Http/Controllers
```

**Check formatting without changes**
```bash
docker-compose exec -T app ./vendor/bin/pint --test
```

**Show formatting changes**
```bash
docker-compose exec -T app ./vendor/bin/pint --diff
```

**Use specific preset**
```bash
docker-compose exec -T app ./vendor/bin/pint --preset=laravel
```

---

## 💾 Database

**Run migrations**
```bash
docker-compose exec -T app php artisan migrate
```

**Rollback migrations**
```bash
docker-compose exec -T app php artisan migrate:rollback
```

**Rollback all migrations**
```bash
docker-compose exec -T app php artisan migrate:reset
```

**Refresh migrations (reset + migrate)**
```bash
docker-compose exec -T app php artisan migrate:refresh
```

**Seed database**
```bash
docker-compose exec -T app php artisan db:seed
```

**Run specific seeder**
```bash
docker-compose exec -T app php artisan db:seed --class=TenantSeeder
```

**Show pending migrations**
```bash
docker-compose exec -T app php artisan migrate:status
```

**Create migration**
```bash
docker-compose exec -T app php artisan make:migration create_invoices_table
```

**Create seeder**
```bash
docker-compose exec -T app php artisan make:seeder InvoiceSeeder
```

**Create model with migration**
```bash
docker-compose exec -T app php artisan make:model Invoice -m
```

---

## 📦 Package Management

**List all packages**
```bash
docker-compose exec -T app php artisan package:discover
```

**Publish vendor assets**
```bash
docker-compose exec -T app php artisan vendor:publish
```

**Publish specific package**
```bash
docker-compose exec -T app php artisan vendor:publish --provider="Laravel\Telescope\TelescopeServiceProvider"
```

**Publish with tag**
```bash
docker-compose exec -T app php artisan vendor:publish --tag=telescope-config
```

---

## 🔄 Cache & Queue

**Clear all caches**
```bash
docker-compose exec -T app php artisan cache:clear
```

**Clear specific cache**
```bash
docker-compose exec -T app php artisan cache:forget key_name
```

**Clear config cache**
```bash
docker-compose exec -T app php artisan config:clear
```

**Cache config**
```bash
docker-compose exec -T app php artisan config:cache
```

**List failed jobs**
```bash
docker-compose exec -T app php artisan queue:failed
```

**Retry failed job**
```bash
docker-compose exec -T app php artisan queue:retry {id}
```

**Flush all failed jobs**
```bash
docker-compose exec -T app php artisan queue:flush
```

**Listen to queue**
```bash
docker-compose exec app php artisan queue:listen
```

---

## 🔐 Other Useful Commands

**Check Laravel version**
```bash
docker-compose exec -T app php artisan --version
```

**Show environment**
```bash
docker-compose exec -T app php artisan env
```

**Generate app key**
```bash
docker-compose exec -T app php artisan key:generate
```

**Publish all assets**
```bash
docker-compose exec -T app php artisan vendor:publish --force
```

**Optimize autoloader**
```bash
docker-compose exec -T app composer dump-autoload --optimize
```

**Show routes**
```bash
docker-compose exec -T app php artisan route:list
```

**Show routes for specific controller**
```bash
docker-compose exec -T app php artisan route:list --controller=Api\\HealthController
```

---

## 📊 Docker Commands

**View logs**
```bash
docker-compose logs -f app
```

**Restart API**
```bash
docker-compose restart app
```

**Rebuild and start**
```bash
docker-compose up -d --build
```

**Stop all services**
```bash
docker-compose down
```

**Show running containers**
```bash
docker-compose ps
```

**Execute command in container**
```bash
docker-compose exec app php artisan migrate
```

**View container logs**
```bash
docker-compose logs app
```

---

## ⚡ Useful Shortcuts

**Run tests with coverage in one command**
```bash
docker-compose exec -T app php artisan test --coverage --parallel
```

**Format code and run tests**
```bash
docker-compose exec -T app sh -c "./vendor/bin/pint && php artisan test"
```

**Run all checks (format, tests, lint)**
```bash
docker-compose exec -T app sh -c "./vendor/bin/pint && php artisan test --coverage"
```

**Set up fresh database with seed**
```bash
docker-compose exec -T app php artisan migrate:refresh --seed
```

---

## 📖 Tips & Tricks

### Run Multiple Tests
```bash
# Run all tests matching a pattern
docker-compose exec -T app php artisan test --filter=api
```

### Monitor Tests in Real-time
```bash
# Watch for changes and auto-run
docker-compose exec -T app php artisan test --watch
```

### Debug Tests
```bash
# Add --verbose for more output
docker-compose exec -T app php artisan test --verbose
```

### Run Fastest Tests First
```bash
# Order tests by slowest
docker-compose exec -T app php artisan test --order-by=duration
```

---

**Last Updated**: 2026-06-08  
**Reference Version**: 1.0
