# Invoiceable - Quick Start Guide

## 🚀 Getting Started

### Starting Services

Use the provided helper script instead of `docker-compose up`:

```bash
./start-services.sh
```

This will:
- ✅ Start all containers
- ✅ Wait for services to be healthy
- ✅ Clear Laravel caches
- ✅ Verify endpoints are responding

### Stopping Services

```bash
./stop-services.sh
```

## 📱 Access Your Application

| Service | URL | Username | Password |
|---------|-----|----------|----------|
| Web App | http://localhost:3000 | N/A | N/A |
| API | http://localhost:8000/api/v1 | N/A | N/A |
| PhpMyAdmin | http://localhost:8080 | invoiceable | invoiceable |

## 🔐 Authentication System

### Register a New Account

Visit: http://localhost:3000/auth/register

Fill in:
- **Name**: Your full name
- **Email**: Your email address
- **Password**: At least 8 characters
- **Confirm Password**: Must match password
- **Organization Name**: Your company/organization

### Login

Visit: http://localhost:3000/auth/login

Use the email and password you registered with.

### API Authentication

All protected API endpoints require a Bearer token:

```bash
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN_HERE"
```

Get the token from the login/register response.

## 📡 API Endpoints

### Public Endpoints

```bash
# Health Check
curl http://localhost:8000/api/v1/health

# Register
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Your Name",
    "email": "your@email.com",
    "password": "SecurePass123",
    "password_confirmation": "SecurePass123",
    "organization_name": "Your Company"
  }'

# Login
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{"email": "your@email.com", "password": "SecurePass123"}'
```

### Protected Endpoints (require token)

```bash
# Get authenticated user
curl -X GET http://localhost:8000/api/v1/auth/me \
  -H "Authorization: Bearer YOUR_TOKEN"

# Logout
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer YOUR_TOKEN"
```

## 📚 Database Information

### Central Database (MySQL)
- **Host**: localhost:3307
- **Database**: invoiceable
- **Username**: invoiceable
- **Password**: invoiceable

Tables:
- `users` - User accounts
- `tenants` - Organizations/tenants
- `tenant_users` - User-tenant relationships
- `tenant_database_connections` - Tenant database configs
- `tenant_domains` - Tenant custom domains

### Tenant Databases (SQLite)
Each tenant has its own SQLite database at:
```
apps/api/database/tenants/{tenant-slug}.sqlite
```

Contains tenant-specific data like invoices, customers, products, etc.

## 🔍 Troubleshooting

### Services won't start

```bash
# Check container status
docker ps -a | grep invoiceable

# Restart a specific container
docker start 083eefaf19de_invoiceable-api

# View logs
docker logs 083eefaf19de_invoiceable-api
```

### API returns 404

Clear Laravel caches:
```bash
docker-compose exec -T api php artisan route:clear
docker-compose exec -T api php artisan config:clear
```

### Database errors

Connect to MySQL and check tables:
```bash
mysql -h localhost -P 3307 -u invoiceable -p invoiceable
```

## 📦 Containers

| Container | Image | Port | Purpose |
|-----------|-------|------|---------|
| invoiceable-web | node:18-alpine | 3000 | Next.js web app |
| invoiceable-api | php:8.4-fpm-alpine | 8000 | Laravel API |
| invoiceable-mysql | mysql:8.0 | 3307 | Central database |
| invoiceable-redis | redis:7-alpine | 6380 | Cache/sessions |
| invoiceable-phpmyadmin | phpmyadmin | 8080 | Database manager |

## 🛠️ Development

### File Structure

```
apps/
├── api/                    # Laravel API
│   ├── app/
│   │   ├── Http/Controllers/Api/AuthController.php
│   │   ├── Models/
│   │   ├── Enums/
│   │   └── Services/Tenancy/
│   ├── routes/api.php
│   └── database/
│       ├── migrations/
│       └── tenants/
│
└── web/                    # Next.js web app
    ├── src/
    │   ├── app/
    │   │   ├── auth/
    │   │   ├── dashboard/
    │   │   └── layout.tsx
    │   └── lib/
    │       └── auth.ts
    └── package.json
```

### Making Changes

**Frontend:**
1. Edit files in `apps/web/src/`
2. Changes auto-reload at http://localhost:3000

**Backend:**
1. Edit files in `apps/api/app/`
2. Restart API or Laravel will reload automatically
3. Clear caches if needed: `./start-services.sh`

## ✨ Features Implemented

- ✅ User registration with email validation
- ✅ User authentication with API tokens
- ✅ Multi-tenant provisioning
- ✅ Per-tenant SQLite databases
- ✅ Protected routes and endpoints
- ✅ User role management
- ✅ Responsive web UI
- ✅ Complete error handling

## 🚀 Next Steps

- [ ] Create invoice management endpoints
- [ ] Build customer management
- [ ] Add product catalog
- [ ] Implement invoice generation
- [ ] Add report generation
- [ ] User invitation system
- [ ] Role-based access control
- [ ] Audit logging

## 📞 Support

For issues or questions:
1. Check container logs: `docker logs container-name`
2. Clear caches: `./start-services.sh`
3. Verify all services are running: `docker ps`
4. Check API health: `curl http://localhost:8000/api/v1/health`

---

**Happy invoicing! 🎉**
