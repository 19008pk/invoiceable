# Laravel Development & Testing Packages

## Installed Packages Overview

This document describes all the development, testing, and debugging packages installed in the Invoiceable Laravel application.

---

## 🔍 Debugging & Monitoring

### 1. **Laravel Telescope** (v5.20.0)
**Purpose**: Comprehensive debugging and monitoring dashboard for Laravel applications

**Features**:
- Request/Response inspection
- Database query monitoring
- Cache interactions
- Queue jobs tracking
- Exception logging
- Email monitoring
- Notification tracking

**Access**:
```
http://localhost:8000/telescope
```

**Setup**:
```bash
php artisan telescope:install
php artisan migrate
```

### 2. **Laravel Pulse** (v1.7.4)
**Purpose**: Real-time application metrics and monitoring

**Features**:
- Server health monitoring
- Application performance metrics
- Request rate monitoring
- Slow requests tracking
- Database query performance
- Cache hit rates
- Queue job monitoring

**Access**:
```
http://localhost:8000/pulse
```

**Setup**:
```bash
php artisan pulse:install
php artisan migrate
```

### 3. **Laravel Horizon** (v5.47.2)
**Purpose**: Beautiful queue monitoring dashboard (for Redis queues)

**Features**:
- Queue job monitoring
- Failed jobs inspection
- Job performance metrics
- Queue metrics and statistics
- Supervisor management
- Job retry visualization

**Access**:
```
http://localhost:8000/horizon
```

**Setup**:
```bash
php artisan horizon:install
php artisan migrate
```

### 4. **Symfony Var Dumper**
**Purpose**: Enhanced variable dumping for debugging

**Usage**:
```php
dump($variable);      // Dump and continue
dd($variable);        // Dump and die
```

---

## 🧪 Testing Frameworks

### 5. **Pest** (v4.7.2)
**Purpose**: Modern, elegant testing framework for PHP (alternative/enhancement to PHPUnit)

**Features**:
- Simpler, more readable syntax than PHPUnit
- Built on top of PHPUnit
- Plugin ecosystem
- Architecture testing
- Mutation testing support
- Faker integration

**Usage**:
```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/TenantResolutionTest.php

# Run with coverage
php artisan test --coverage

# Run with mutation testing
php artisan test --mutate
```

**Example Test**:
```php
test('can create a tenant', function () {
    $response = $this->post('/api/tenants', [
        'name' => 'Test Company',
    ]);

    expect($response->status())->toBe(201);
});
```

### 6. **Laravel Dusk** (v8.6.0)
**Purpose**: Browser-based automated testing framework

**Features**:
- Automated browser testing
- JavaScript interaction support
- Multi-browser testing
- Screenshot capture
- Console log assertions
- DOM element assertions

**Setup**:
```bash
php artisan dusk:install
```

**Example Test**:
```php
public function test_user_can_login()
{
    $this->browse(function (Browser $browser) {
        $browser->visit('/login')
                ->type('email', 'test@example.com')
                ->type('password', 'password')
                ->press('Login')
                ->assertPathIs('/dashboard');
    });
}
```

### 7. **Pest Plugins**

#### Pest Plugin Faker (v4.0.0)
Faker integration for Pest tests
```php
test('can create user with fake data', function () {
    $user = User::factory()
        ->name(fake()->name())
        ->create();
});
```

#### Pest Plugin Arch (v4.0.2)
Architecture testing - enforce code structure rules
```php
test('controllers should not depend on models')
    ->expect('App\\Http\\Controllers')
    ->not->toUse('App\\Models');
```

#### Pest Plugin Profanity (v4.2.1)
Detect and prevent profanity in tests

#### Pest Plugin Mutate (v4.0.1)
Mutation testing to verify test quality

---

## 🛠️ Development Tools

### 8. **Laravel IDE Helper** (v3.7.0)
**Purpose**: IDE autocomplete support and code insights

**Features**:
- Autocomplete for Laravel facades
- Method signature hints
- Model property hints
- Database query builder hints

**Setup**:
```bash
php artisan ide-helper:generate
php artisan ide-helper:models
php artisan ide-helper:meta
```

### 9. **Laravel Tinker** (Pre-installed)
**Purpose**: Interactive shell for experimenting with code

**Usage**:
```bash
php artisan tinker
```

Then in the shell:
```php
>>> $user = new User();
>>> $user->name = 'John Doe';
>>> $user->save();
```

---

## 📊 Additional Development Tools

### 10. **Livewire** (v4.3.1)
**Purpose**: Build dynamic components without JavaScript
- Real-time component reactivity
- Form handling
- Validation
- Event broadcasting

### 11. **Laravel Sentinel** (v1.1.0)
**Purpose**: Security monitoring and compliance
- Security events tracking
- Suspicious activity detection
- Audit logging

### 12. **PHPUnit** (v12.5.28)
**Purpose**: Unit testing framework (underlying test framework)

---

## 🚀 Quick Start Guide

### Publish Package Configuration

```bash
# Telescope
php artisan vendor:publish --tag=telescope-config
php artisan vendor:publish --tag=telescope-assets

# Pulse
php artisan vendor:publish --tag=pulse-config
php artisan vendor:publish --tag=pulse-dashboard

# Horizon
php artisan vendor:publish --tag=horizon-assets
php artisan vendor:publish --tag=horizon-config

# IDE Helper
php artisan ide-helper:generate
```

### Run Tests

```bash
# All tests
php artisan test

# Specific test
php artisan test tests/Feature/TenantResolutionTest.php

# With coverage report
php artisan test --coverage

# Watch mode (rerun on file change)
php artisan test --watch

# Parallel testing
php artisan test --parallel

# With mutation testing
php artisan test --mutate
```

### Browser Testing

```bash
# Install Dusk
php artisan dusk:install

# Run Dusk tests
php artisan dusk

# Run specific test
php artisan dusk tests/Browser/LoginTest.php
```

### Debug Application

```bash
# Tinker
php artisan tinker

# View logs
tail -f storage/logs/laravel.log

# Check Telescope
curl http://localhost:8000/telescope/api/requests
```

---

## 📋 Development Workflow

### 1. **Development**
- Use Tinker to prototype
- Use IDE Helper for IDE support
- Watch for real-time feedback

### 2. **Testing**
- Write unit tests with Pest
- Write feature tests with Pest
- Use Dusk for browser testing
- Check mutation tests for coverage quality

### 3. **Debugging**
- Use Telescope for request inspection
- Use Pulse for performance metrics
- Use var_dumper for quick debugging
- Check Horizon for queue jobs

### 4. **Monitoring**
- Monitor with Telescope dashboard
- Track performance with Pulse
- Watch queues with Horizon
- Review logs and metrics

---

## 🔗 Environment Integration

All packages are configured to work with:
- **Database**: MySQL (localhost:3307)
- **Cache**: Redis (localhost:6381)
- **Queue**: Redis
- **Session**: Redis

---

## 📚 Resources

- [Laravel Telescope Documentation](https://laravel.com/docs/telescope)
- [Laravel Pulse Documentation](https://laravel.com/docs/pulse)
- [Laravel Horizon Documentation](https://laravel.com/docs/horizon)
- [Pest Documentation](https://pestphp.com)
- [Laravel Dusk Documentation](https://laravel.com/docs/dusk)
- [Laravel IDE Helper](https://github.com/barryvdh/laravel-ide-helper)

---

## ⚙️ Configuration Files

After publishing, configuration files will be available at:
- `config/telescope.php` - Telescope configuration
- `config/pulse.php` - Pulse configuration
- `config/horizon.php` - Horizon configuration
- `config/pest.php` - Pest configuration

---

## 🎯 Next Steps

1. **Publish Configurations**:
   ```bash
   docker-compose exec -T app php artisan vendor:publish --tag=telescope-config
   docker-compose exec -T app php artisan vendor:publish --tag=pulse-config
   docker-compose exec -T app php artisan vendor:publish --tag=horizon-assets
   ```

2. **Create Test Files**:
   ```bash
   docker-compose exec -T app php artisan make:test UserTest
   docker-compose exec -T app php artisan dusk:make LoginTest
   ```

3. **Run Tests**:
   ```bash
   docker-compose exec -T app php artisan test
   ```

4. **Access Dashboards**:
   - Telescope: http://localhost:8000/telescope
   - Pulse: http://localhost:8000/pulse
   - Horizon: http://localhost:8000/horizon

---

**Installation Date**: 2026-06-08  
**Total Packages Installed**: 31 (including dependencies)  
**Development Environment**: Docker with MySQL & Redis
