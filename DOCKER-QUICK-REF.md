# Docker Quick Reference

## 🚀 Quick Start

```bash
make setup          # Full setup in one command
```

## 📋 Common Commands

| Command | Purpose |
|---------|---------|
| `make up` | Start services |
| `make down` | Stop services |
| `make shell` | Open app shell |
| `make logs` | View all logs |
| `make migrate` | Run migrations |
| `make test` | Run tests |
| `make clean` | Remove containers & volumes |

## 🔗 Service URLs

| Service | URL | Login |
|---------|-----|-------|
| API | http://localhost:8000 | - |
| pgAdmin | http://localhost:5050 | admin@invoiceable.local / admin |
| Database | localhost:5432 | invoiceable / invoiceable |
| Redis | localhost:6379 | - |

## 💾 Database Management

```bash
make migrate               # Run pending migrations
make migrate-fresh        # Reset and re-run migrations
make seed                 # Seed database
make tenant-create        # Create a new tenant interactively
```

## 🧪 Testing

```bash
make test                 # All tests
make test-unit            # Unit tests only
make test-feature         # Feature tests only
make lint                 # Check code style
make lint-fix             # Auto-fix code style
```

## 🛠️ Development

```bash
make shell                       # Enter app container
docker-compose exec app artisan  # Run artisan commands
docker-compose exec app composer # Run composer commands
docker-compose exec app npm      # Run npm commands
```

## 📊 Monitoring

```bash
make ps                   # Show container status
make logs                 # View all logs
make logs-app             # View app logs only
make logs-db              # View database logs
docker-compose stats      # Live resource usage
```

## 🗑️ Cleanup

```bash
make clean                # Stop and remove containers, keep code
make clean-all            # Complete cleanup including vendor/node_modules
docker volume prune       # Remove unused volumes
docker image prune        # Remove unused images
```

## 🚨 Troubleshooting

| Issue | Solution |
|-------|----------|
| Container won't start | `make logs` to check errors |
| Database not accessible | Ensure postgres service is running: `docker-compose ps` |
| Permission denied | Run: `docker-compose exec app chmod -R 775 storage bootstrap/cache` |
| Migrations pending | Run: `make migrate` |

## 📝 Notes

- All code changes are hot-reloaded (no rebuild needed)
- Database data persists in Docker volumes
- Remove volumes with `make clean` to reset database
- For production: use `docker-compose.prod.yml`

## 🎯 First Steps

```bash
# 1. Setup
make setup

# 2. Check status
make ps

# 3. View logs
make logs

# 4. Run tests
make test

# 5. Enter shell
make shell
```
