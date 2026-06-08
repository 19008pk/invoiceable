# Docker Setup Guide for Invoiceable

This guide explains how to run the entire Invoiceable platform using Docker.

## Prerequisites

- [Docker Desktop](https://www.docker.com/products/docker-desktop) or Docker Engine
- [Docker Compose](https://docs.docker.com/compose/install/) (included with Docker Desktop)
- At least 4GB free RAM
- At least 20GB free disk space

## Quick Start

### 1. Prepare Environment File

Copy the Docker environment file:

```bash
cp .env.docker .env.local
```

Or set it as the active environment:

```bash
export $(cat .env.docker | xargs)
```

### 2. Build and Start All Services

```bash
docker-compose up --build
```

This command will:
- Build the web app Docker image
- Build the API Docker image
- Create and start MySQL database
- Create and start Redis cache
- Run database migrations automatically
- Start all services

First run takes 5-10 minutes.

### 3. Access the Application

Once all services are healthy (all containers show "healthy" status):

| Service | URL | Purpose |
|---------|-----|---------|
| **Web App** | http://localhost:3000 | Invoiceable web interface |
| **API** | http://localhost:8000 | REST API backend |
| **PhpMyAdmin** | http://localhost:8080 | Database management |
| **MySQL** | localhost:3306 | Direct database connection |
| **Redis** | localhost:6379 | Cache server |

### 4. Stop All Services

```bash
docker-compose down
```

To also remove volumes (database data):

```bash
docker-compose down -v
```

## Docker Compose Services

### MySQL (invoiceable-mysql)
- **Port**: 3306
- **Database**: invoiceable
- **User**: invoiceable
- **Password**: invoiceable
- **Root Password**: root
- **Volume**: mysql_data (persistent)

### Redis (invoiceable-redis)
- **Port**: 6379
- **Type**: Cache & queue server
- **Volume**: redis_data (persistent)

### API (invoiceable-api)
- **Port**: 8000
- **Framework**: Laravel 13.14
- **Volume**: ./apps/api (live reload)
- **Depends on**: MySQL, Redis
- **Auto-runs migrations on startup**

### Web (invoiceable-web)
- **Port**: 3000
- **Framework**: Next.js 15
- **Volume**: ./apps/web (live reload)
- **Depends on**: API
- **Volume**: web_node_modules (production build)

### PhpMyAdmin (invoiceable-phpmyadmin)
- **Port**: 8080
- **Purpose**: Web-based database management
- **Optional**: Can be disabled in docker-compose.yml

## Common Commands

### View Logs

View logs from all services:
```bash
docker-compose logs -f
```

View logs from specific service:
```bash
docker-compose logs -f web
docker-compose logs -f api
docker-compose logs -f mysql
```

### Execute Commands in Containers

Run Laravel command in API container:
```bash
docker-compose exec api php artisan tinker
```

Run npm command in web container:
```bash
docker-compose exec web npm install package-name
```

Access MySQL shell:
```bash
docker-compose exec mysql mysql -u invoiceable -pinvoiceable invoiceable
```

### Rebuild Services

Rebuild after code changes:
```bash
docker-compose build web
docker-compose up -d web
```

Rebuild all services:
```bash
docker-compose up --build
```

### Database Operations

Run migrations:
```bash
docker-compose exec api php artisan migrate
```

Seed database:
```bash
docker-compose exec api php artisan db:seed
```

Fresh migration (caution: removes data):
```bash
docker-compose exec api php artisan migrate:fresh --seed
```

Tinker (interactive shell):
```bash
docker-compose exec api php artisan tinker
```

## Monitoring Services

Check service health:
```bash
docker-compose ps
```

Output shows container status and health:
```
NAME                    STATUS              PORTS
invoiceable-mysql       Up (healthy)        3306/tcp
invoiceable-redis       Up (healthy)        6379/tcp
invoiceable-api         Up (healthy)        8000/tcp
invoiceable-web         Up (healthy)        3000/tcp
invoiceable-phpmyadmin  Up                  8080/tcp
```

### Health Check Details

Each service has health checks defined:
- **MySQL**: mysqladmin ping
- **Redis**: redis-cli ping
- **API**: curl to /api/health endpoint
- **Web**: wget to http://localhost:3000

## Configuration

### Environment Variables

Edit `.env.local` to customize:

```bash
# Database
DB_DATABASE=invoiceable
DB_USERNAME=invoiceable
DB_PASSWORD=invoiceable
DB_ROOT_PASSWORD=root

# API
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Web
NEXT_PUBLIC_API_URL=http://localhost:8000/api
NODE_ENV=production
```

### Port Customization

Edit `docker-compose.yml` to change ports:

```yaml
services:
  web:
    ports:
      - "3001:3000"  # Change external port from 3000 to 3001
```

Then restart:
```bash
docker-compose down
docker-compose up -d
```

## Development Workflow

### Hot Reload

Both web and API have live code reloading:

```bash
# Modify files in apps/web or apps/api
# Changes are automatically detected and reloaded
docker-compose logs -f web
docker-compose logs -f api
```

### Installing Dependencies

Add npm package to web:
```bash
docker-compose exec web npm install axios
```

Add Composer package to API:
```bash
docker-compose exec api composer require some/package
```

### Running Tests

Run Laravel tests:
```bash
docker-compose exec api php artisan test
```

Run specific test:
```bash
docker-compose exec api php artisan test tests/Unit/Models/TenantTest.php
```

## Troubleshooting

### Port Already in Use

If port 3000, 8000, 3306, or 6379 is already in use:

```bash
# Find process using port
lsof -i :3000

# Kill process
kill -9 <PID>
```

Or change ports in `docker-compose.yml`.

### Container Won't Start

Check logs:
```bash
docker-compose logs web
docker-compose logs api
docker-compose logs mysql
```

Common issues:
- Insufficient disk space: Free up space
- Port conflicts: Change ports in docker-compose.yml
- Memory issues: Increase Docker memory allocation

### Database Connection Refused

Wait for MySQL to be healthy:
```bash
docker-compose up mysql
# Wait for health check to pass (1-2 minutes)
```

Then start other services:
```bash
docker-compose up
```

### Migrations Failed

Check API logs:
```bash
docker-compose logs api
```

Manually run migrations:
```bash
docker-compose exec api php artisan migrate
```

Reset database:
```bash
docker-compose exec api php artisan migrate:fresh
```

### Web App Not Loading

Ensure API is healthy:
```bash
curl http://localhost:8000/api/health
```

Check web logs:
```bash
docker-compose logs -f web
```

Verify NEXT_PUBLIC_API_URL in web container:
```bash
docker-compose exec web env | grep NEXT_PUBLIC_API_URL
```

### Permission Issues

Fix file permissions:
```bash
docker-compose exec api chmod -R 775 storage bootstrap/cache
```

## Performance Tips

### 1. Use Named Volumes

Already configured - data persists between restarts.

### 2. Limit Resource Usage

Edit `docker-compose.yml`:

```yaml
services:
  api:
    deploy:
      resources:
        limits:
          cpus: '1'
          memory: 512M
```

### 3. Disable Unused Services

Comment out PhpMyAdmin in `docker-compose.yml` if not needed:

```yaml
# phpmyadmin:
#   image: phpmyadmin:5.2-apache
#   ...
```

### 4. Build Optimization

Use `.dockerignore` to exclude unnecessary files from builds.

## Cleanup

### Remove Stopped Containers

```bash
docker-compose down
```

### Remove All Docker Resources

```bash
docker system prune -a --volumes
```

**Warning**: This deletes all Docker data!

### Clear Specific Volume

```bash
docker volume rm invoiceable_mysql_data
```

## Advanced Usage

### Override Services

Create `docker-compose.override.yml`:

```yaml
version: '3.9'
services:
  web:
    environment:
      NODE_ENV: development
```

This file is automatically loaded and overrides settings.

### Custom Network

Containers can communicate using service names:

```bash
docker-compose exec web curl http://api:8000/api/health
```

### View Container Details

```bash
docker-compose ps -a
docker inspect invoiceable-web
docker container stats
```

## Production Considerations

⚠️ **This setup is for development only!**

For production:
1. Use environment-specific configuration
2. Enable HTTPS/SSL
3. Set `APP_DEBUG=false`
4. Use proper database backups
5. Implement proper logging
6. Use container orchestration (Kubernetes)
7. Set resource limits
8. Enable container restart policies

## Getting Help

### Docker Logs
```bash
docker-compose logs --tail=100 service_name
```

### Container Shell
```bash
docker-compose exec api /bin/sh
docker-compose exec web /bin/sh
```

### Docker Info
```bash
docker info
docker version
docker-compose version
```

## Next Steps

1. ✅ Services are running
2. Access web app at http://localhost:3000
3. Create an account and login
4. Create a tenant organization
5. Invite team members
6. Start using Invoiceable!

For development help, see [SETUP.md](SETUP.md) and [ARCHITECTURE.md](ARCHITECTURE.md).
