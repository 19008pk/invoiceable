# MySQL Migration Summary

## Changes Made

Successfully migrated Invoiceable from **PostgreSQL** to **MySQL 8.4** database.

### 1. Docker Configuration Changes

#### docker-compose.yml
- **Replaced**: PostgreSQL 17 Alpine → **MySQL 8.4**
- **Service**: `postgres` → `mysql`
- **Port**: 5432 → **3306**
- **Updated volumes**: `postgres_data` → `mysql_data`
- **Updated health check**: pg_isready → mysqladmin ping
- **Replaced**: pgAdmin → **phpMyAdmin** (MySQL management UI)

#### Dockerfile
- **Removed**: PostgreSQL client and dev libraries
- **Updated**: Extension installation to use only `pdo_mysql`
- Simplified dependencies (no PostgreSQL dev tools needed)

#### .env.example
- **DB_CONNECTION**: `pgsql` → `mysql`
- **DB_HOST**: `postgres` → `mysql`
- **DB_PORT**: `5432` → `3306`

#### docker-compose.override.yml
- **Replaced**: PostgreSQL section → MySQL section
- **Updated environment**: POSTGRES_* variables → MYSQL_* variables

### 2. Database Access

#### Old (PostgreSQL)
```
Host: localhost:5432
Tool: pgAdmin (port 5050)
URL: http://localhost:5050
```

#### New (MySQL)
```
Host: localhost:3306
Tool: phpMyAdmin (port 5050)
URL: http://localhost:5050
```

### 3. Database Credentials

```
Database: invoiceable
Username: invoiceable
Password: invoiceable
Root Password: root
```

### 4. Connection String

#### Laravel .env
```env
DB_CONNECTION=mysql
DB_HOST=mysql
DB_PORT=3306
DB_DATABASE=invoiceable
DB_USERNAME=invoiceable
DB_PASSWORD=invoiceable
```

### 5. Service Status

After starting, you should see:

```
Name              Command                  State           Ports
------            -------                  -----           -----
invoiceable_api   docker-php-entrypoint    Up              0.0.0.0:8000->8000/tcp
invoiceable_mysql docker entrypoint.sh     Up (healthy)    0.0.0.0:3306->3306/tcp
invoiceable_redis redis-entrypoint         Up (healthy)    0.0.0.0:6381->6379/tcp
invoiceable_phpmyadmin  docker-entrypoint  Up              0.0.0.0:5050->80/tcp
```

## Running the Migrations

After starting the services:

```bash
# Run database migrations
docker-compose exec app php artisan migrate

# Create a tenant
docker-compose exec app php artisan tenant:create "Company Name" --slug=company

# Seed the database
docker-compose exec app php artisan db:seed
```

## Accessing phpMyAdmin

Once services are running:

1. **URL**: http://localhost:5050
2. **Access method**: Server dropdown → select "mysql"
3. **Credentials**:
   - Username: `invoiceable` or `root`
   - Password: `invoiceable` or `root`

## Commands

```bash
# Start services
make up

# View logs
make logs

# Run migrations
docker-compose exec app php artisan migrate

# View MySQL directly
docker-compose exec mysql mysql -u invoiceable -pinvoiceable invoiceable

# Reset database
make clean
make up
docker-compose exec app php artisan migrate
```

## File Changes Summary

| File | Change |
|------|--------|
| `docker-compose.yml` | PostgreSQL → MySQL, pgAdmin → phpMyAdmin |
| `Dockerfile` | Removed PostgreSQL, kept only MySQL extensions |
| `.env.example` | DB_CONNECTION, host, port updated to MySQL |
| `docker-compose.override.yml` | PostgreSQL env vars → MySQL env vars |

## Tenant Database Configuration

For tenant-specific databases, ensure your tenant provisioning uses:

```php
// In TenantProvisioner.php
'driver' => 'mysql',
'host' => env('DB_HOST', 'mysql'),
'port' => env('DB_PORT', 3306),
```

## Benefits of MySQL

✅ More widely used and supported  
✅ Simpler setup with built-in tools (phpMyAdmin)  
✅ Better compatibility with shared hosting providers  
✅ Excellent performance for small-to-medium projects  
✅ Rich ecosystem of tools and libraries  

## Troubleshooting

### MySQL won't start
```bash
# Check logs
docker-compose logs mysql

# Verify port not in use
netstat -tulpn | grep 3306

# Restart
docker-compose down -v
docker-compose up -d
```

### Can't connect to database
```bash
# Test connection
docker-compose exec mysql mysql -u invoiceable -pinvoiceable -e "SELECT 1"

# Check environment variables
docker-compose exec app php artisan env
```

### Migrations failed
```bash
# Fresh migration
docker-compose exec app php artisan migrate:fresh

# With seed
docker-compose exec app php artisan migrate:fresh --seed
```

---

**Migration Date**: 2026-06-08  
**Status**: ✅ Complete  
**Database**: MySQL 8.4  
**Management Tool**: phpMyAdmin
