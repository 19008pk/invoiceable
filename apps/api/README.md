# Invoiceable API

Laravel API for Invoiceable. This app uses a central landlord database plus one database per tenant.

## Local Setup
```bash
cd apps/api
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
```

The default local setup uses SQLite for the central database.

## Tenancy Model
- Central database: users, tenants, tenant domains, tenant memberships, invitations, subscriptions, and tenant database connection records.
- Tenant database: tenant settings, devices, customers, products, invoices, invoice items, payments, sync operations, and audit logs.
- Tenant API requests resolve the tenant from `X-Tenant-ID` or a configured tenant domain.

## Create a Tenant
```bash
php artisan tenant:create "Acme Services" --slug=acme --domain=acme.localhost
```

This creates the central tenant record, creates a tenant database connection, provisions the tenant database, and seeds tenant settings.

## Provision an Existing Tenant
Create a tenant and tenant database connection in the central database, then run:

```bash
php artisan tenant:provision {tenant-id-or-slug}
```

For local SQLite tenant databases, the provisioner creates the database file, runs tenant migrations from `database/migrations/tenant`, and seeds default tenant settings.

## API Endpoints
```text
GET /api/v1/health
GET /api/v1/tenant/current
```

`/api/v1/tenant/current` requires tenant context:

```bash
curl -H "X-Tenant-ID: 1" http://127.0.0.1:8000/api/v1/tenant/current
```

## Verification
```bash
php artisan test
./vendor/bin/pint --test
```
