# System Architecture

## Architecture Goals
- Offline-first user experience with reliable local persistence.
- Clear separation between client state, sync logic, API contracts, and server persistence.
- Strong tenant isolation using a database-per-tenant model.
- Laravel backend with explicit tenant resolution before tenant data access.
- Deployment model that supports web, desktop, and mobile clients.

## Recommended Stack
| Layer | Recommendation | Notes |
| --- | --- | --- |
| Web frontend | React + TypeScript | Shared UI and domain logic where practical. |
| Desktop app | Tauri + React | Lightweight native shell with SQLite access. |
| Mobile app | React Native | Reuse validation and API client logic. |
| Backend API | Laravel | Primary backend for APIs, tenancy, queues, jobs, validation, and domain rules. |
| Tenancy model | Database per tenant | Central database stores accounts, users, tenant registry, domains, subscriptions, and provisioning metadata; each tenant has its own business database. |
| Central database | PostgreSQL or MySQL | Stores landlord/system data only. PostgreSQL is preferred if the team has no existing MySQL dependency. |
| Tenant databases | PostgreSQL or MySQL | Source of truth for each tenant's customers, invoices, payments, reports, sync operations, and audit logs. |
| Local database | SQLite | Durable offline storage per device. |
| Cache/queue | Redis | Background jobs, rate limits, and async processing. |
| Object storage | S3-compatible storage | Invoice PDFs, logos, exports, attachments. |
| Monitoring | Sentry + metrics/log aggregation | Errors, performance, and sync failures. |

## High-Level Components
- Client apps: web, desktop, and mobile interfaces.
- Local data layer: SQLite schema, local indexes, and pending sync queue.
- Sync engine: pushes local mutations, pulls server changes, resolves conflicts.
- Laravel API layer: authentication, tenant resolution, tenant-scoped CRUD, reporting, and sync endpoints.
- Central tenancy layer: tenant registry, domain/subdomain mapping, user membership, provisioning, billing metadata, and tenant database connection management.
- Tenant domain layer: validation, business rules, audit logging, and event publication inside the resolved tenant context.
- Storage layer: central database, tenant databases, Redis, local SQLite, and object storage.

## Laravel Tenancy Model
- Use a central landlord database for platform-owned records: users, tenants, tenant domains, memberships, invitations, subscriptions, and provisioning state.
- Use one separate database per tenant for business-owned records: customers, products/services, invoices, invoice items, payments, reports, sync operations, devices, and audit logs.
- Resolve the tenant from a trusted source such as subdomain, custom domain, route parameter, or selected tenant context before accessing tenant data.
- Initialize the tenant database connection at the middleware boundary before controllers, jobs, policies, validation rules, or model queries touch tenant tables.
- Run central migrations separately from tenant migrations.
- Provision tenant databases through an idempotent job that creates the database, runs tenant migrations, seeds default settings, and records provisioning status.
- Queue jobs that touch tenant data must carry tenant identity and reinitialize tenancy before executing.

## Data Ownership
- The central database is the canonical source of truth for platform identity, tenant registry, and membership.
- Each tenant database is the canonical source of truth for that tenant's business records.
- SQLite is the per-device working copy for offline-capable clients.
- The server assigns canonical IDs and authoritative version numbers.
- Clients may generate temporary local IDs and idempotency keys.

## Integration Boundaries
- Clients communicate with the backend through versioned REST APIs.
- Sync uses dedicated endpoints, not ad hoc CRUD replay.
- PDF generation can run on the server for canonical invoices and locally for offline preview.
- Reporting reads from the resolved tenant database; offline reports may be limited to locally available records.
- Cross-tenant administration reads from the central database and never queries tenant business data without an explicit support/admin workflow.

## Reliability Principles
- Every write operation uses an idempotency key.
- Every mutable synced record has a version or revision field.
- Tenant context is initialized before any tenant query, job, policy, or report runs.
- Tenant database migrations are versioned, repeatable, and observable across all tenant databases.
- Every sync operation is observable through logs, retry counts, and user-visible status.
