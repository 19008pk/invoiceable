# Docker Setup Guide - Invoiceable

This guide explains how to set up and run the Invoiceable application using Docker.

## Prerequisites

- Docker (v20.10+)
- Docker Compose (v2.0+)
- Git

## Quick Start

### 1. Clone and Setup

```bash
cd invoiceable
bash scripts/docker-setup.sh
```

Or using Make:

```bash
make setup
```

This script will:
- Build Docker images
- Start all services
- Install composer dependencies
- Generate Laravel app key
- Run database migrations
- Create a demo tenant

### 2. Access the Application

After setup, the following services will be available:

- **API**: http://localhost:8000
- **pgAdmin**: http://localhost:5050 (admin@invoiceable.local / admin)
- **Database**: localhost:5432
- **Redis**: localhost:6379

## Docker Services

### 1. **app** - Laravel API
- PHP 8.3 FPM
- Composer & NPM
- Runs on port 8000 (development) or 9000 (production)
- Hot-reload enabled with mounted volumes

### 2. **postgres** - PostgreSQL Database
- Central database for multi-tenant setup
- Persistent volume: `postgres_data`
- Port: 5432
- Credentials:
  - Database: `invoiceable`
  - User: `invoiceable`
  - Password: `invoiceable`

### 3. **redis** - Redis Cache & Session Store
- Caching, sessions, and queue driver
- Persistent volume: `redis_data`
- Port: 6379

### 4. **pgadmin** - PostgreSQL Management UI
- Web interface for database management
- Port: 5050
- Credentials: admin@invoiceable.local / admin

## Environment Configuration

The application uses environment variables from `.env` file. A `.env.example` is provided.

Key environment variables:

```env
APP_ENV=local          # local or production
APP_DEBUG=true         # Debug mode
DB_HOST=postgres       # Database host (docker service name)
DB_DATABASE=invoiceable
DB_USERNAME=invoiceable
DB_PASSWORD=invoiceable
CACHE_DRIVER=redis
REDIS_HOST=redis
```

## Common Commands

### Development

```bash
# View logs
docker-compose logs -f app

# Enter application shell
docker-compose exec app bash

# Run artisan commands
docker-compose exec app php artisan <command>

# Install composer dependencies
docker-compose exec app composer install

# Install npm dependencies
docker-compose exec app npm install
```

### Using Makefile (Recommended)

```bash
# Help
make help

# Setup
make setup

# Start/Stop
make up
make down

# Development
make shell
make logs

# Database
make migrate
make migrate-fresh
make seed
make tenant-create

# Testing
make test
make test-unit
make test-feature

# Code quality
make lint
make lint-fix

# Cleanup
make clean
make clean-all
```

### Using Bash Scripts

```bash
# Start
bash scripts/docker-setup.sh

# Stop
bash scripts/docker-down.sh
```

## Database Management

### Run Migrations

```bash
make migrate
# or
docker-compose exec app php artisan migrate
```

### Fresh Migration (Drops All)

```bash
make migrate-fresh
# or
docker-compose exec app php artisan migrate:fresh
```

### Create a Tenant

```bash
make tenant-create
# or
docker-compose exec app php artisan tenant:create "Company Name" --slug=slug --domain=domain.local
```

### Access Database via pgAdmin

1. Go to http://localhost:5050
2. Login with admin@invoiceable.local / admin
3. Create new server connection:
   - Host: postgres
   - Username: invoiceable
   - Password: invoiceable

## Testing

### Run All Tests

```bash
make test
# or
docker-compose exec app php artisan test
```

### Run Specific Test Suite

```bash
make test-unit      # Unit tests only
make test-feature   # Feature tests only
```

## Code Quality

### Check Code Style

```bash
make lint
# or
docker-compose exec app vendor/bin/pint --test
```

### Fix Code Style

```bash
make lint-fix
# or
docker-compose exec app vendor/bin/pint
```

## Production Deployment

### Using Production Configuration

```bash
docker-compose -f docker-compose.yml -f docker-compose.prod.yml up
```

This uses:
- Production Dockerfile target (PHP-FPM only, no dev tools)
- Nginx web server
- Optimized images
- Environment variables from `.env.prod`

### Environment Setup for Production

Create `.env.prod`:

```env
APP_ENV=production
APP_DEBUG=false
DB_HOST=postgres
DB_PASSWORD=<secure-password>
REDIS_PASSWORD=<secure-password>
APP_URL=https://your-domain.com
```

## Troubleshooting

### Container Won't Start

Check logs:
```bash
docker-compose logs app
docker-compose logs postgres
docker-compose logs redis
```

### Database Connection Issues

1. Ensure postgres service is healthy:
   ```bash
   docker-compose exec postgres pg_isready -U invoiceable
   ```

2. Check if migrations have run:
   ```bash
   docker-compose exec app php artisan migrate:status
   ```

### Permission Issues

If you encounter permission errors:
```bash
docker-compose exec app chown -R www-data:www-data /app/storage
docker-compose exec app chmod -R 775 /app/storage /app/bootstrap/cache
```

### Clear Cache

```bash
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan view:clear
```

### Rebuild Images

If you need to rebuild after dependency changes:
```bash
make build
# or
docker-compose build --no-cache
```

## Volume Management

### View Volumes

```bash
docker volume ls | grep invoiceable
```

### Remove Volumes

```bash
docker-compose down -v
# or
make clean
```

### Backup Database Volume

```bash
docker run --rm -v invoiceable_postgres_data:/data -v $(pwd):/backup \
  alpine tar czf /backup/postgres-backup.tar.gz -C /data .
```

## Networking

All services communicate through the `invoiceable` Docker network. Service hostnames are:
- `postgres` - Database
- `redis` - Cache/Session
- `app` - Laravel application

## Advanced Configuration

### Custom Database Password

Edit `docker-compose.yml` and change the `DB_PASSWORD` environment variable, then rebuild:

```bash
make clean
make setup
```

### Using Different Database

To use MySQL instead of PostgreSQL, modify `docker-compose.yml`:

```yaml
mysql:
  image: mysql:8.0
  environment:
    MYSQL_DATABASE: invoiceable
    MYSQL_USER: invoiceable
    MYSQL_PASSWORD: invoiceable
    MYSQL_ROOT_PASSWORD: root
```

And update app environment:
```env
DB_CONNECTION=mysql
DB_HOST=mysql
```

### Enable Xdebug

Edit the Dockerfile to enable Xdebug in development:

```dockerfile
RUN docker-php-ext-install xdebug
COPY docker/php/xdebug.ini /usr/local/etc/php/conf.d/xdebug.ini
```

## File Structure

```
invoiceable/
├── Dockerfile                          # Multi-stage build
├── docker-compose.yml                  # Development services
├── docker-compose.override.yml         # Local overrides
├── docker-compose.prod.yml             # Production services
├── .dockerignore                       # Docker build ignore
├── docker/
│   └── nginx/
│       ├── nginx.conf                  # Nginx main config
│       └── conf.d/
│           └── default.conf            # Nginx site config
├── scripts/
│   ├── docker-setup.sh                 # Setup script
│   └── docker-down.sh                  # Teardown script
├── Makefile                            # Make commands
├── .env.example                        # Environment template
└── apps/
    └── api/
        ├── .env                        # Application env (created)
        ├── app/
        ├── database/
        ├── routes/
        ├── storage/
        └── tests/
```

## Next Steps

1. Review the [Functional Requirements Document](00-FRD.md)
2. Check [API Specification](06-api-specification.md)
3. Set up your IDE for local development
4. Start building features!

## Support

For issues or questions:
- Check logs: `docker-compose logs -f`
- Review [troubleshooting](#troubleshooting) section
- Check Docker documentation: https://docs.docker.com/
