# Database Design

## Design Principles
- The central landlord database stores platform identity, tenant registry, memberships, domains, subscriptions, and provisioning state.
- Each tenant has a separate business database that stores customers, products, invoices, payments, reports, sync operations, devices, and audit logs.
- SQLite stores a local working copy for one tenant/device pair.
- Tenant business tables generally do not require `organization_id` because database isolation is the primary boundary.
- Keep `tenant_id` in selected tenant tables only when useful for audit metadata, diagnostics, exports, or defensive validation.
- Financial records use decimal numeric types, never floating point.
- Soft delete business records that participate in invoices, payments, or audit trails.

## Central Database Entities
| Entity | Purpose |
| --- | --- |
| users | Login identity. |
| tenants | Business tenant registry, display name, status, and provisioning state. |
| tenant_domains | Subdomain/custom-domain routing for tenant resolution. |
| tenant_users | User membership, role, and active status for each tenant. |
| invitations | Pending tenant invitations. |
| subscriptions | Plan, billing, and account lifecycle metadata where applicable. |
| tenant_database_connections | Database name, connection metadata, migration version, and health status. |

## Tenant Database Entities
| Entity | Purpose |
| --- | --- |
| tenant_settings | Business profile, invoice numbering, currency, tax defaults, and branding. |
| devices | Trusted devices used for offline sync. |
| customers | Invoice recipients and receivable balances. |
| products | Billable products and services. |
| invoices | Invoice header, customer, status, totals, and numbering. |
| invoice_items | Snapshot of products/services charged on an invoice. |
| payments | Payment records applied to invoices. |
| sync_operations | Server-side record of accepted sync operations. |
| audit_logs | Immutable security and business event history. |

## Required Common Columns
- `id`
- `created_at`
- `updated_at`
- `deleted_at` for soft-deletable tables
- `version` for synced mutable records
- `created_by`
- `updated_by`

## Important Constraints
- Invoice numbers are unique inside a tenant database per fiscal/numbering series.
- Payment idempotency keys are unique inside a tenant database.
- Invoice item totals must reconcile with invoice subtotal, tax, discount, and total.
- Payments cannot apply to invoices outside the same tenant database.
- Central role assignments must reference active tenant memberships.
- Tenant database names and connection records must be unique in the central database.

## Indexes
- Central database: indexes on `tenants.status`, `tenant_domains.domain`, `tenant_users.user_id`, and `tenant_users.tenant_id`.
- Tenant databases: indexes on `invoices.status`, `invoices.customer_id`, `invoices.invoice_date`, `invoices.due_date`, `payments.customer_id`, and `audit_logs.entity_type/entity_id`.
- `(device_id, created_at)` on sync operations.

## Migration Strategy
- Central migrations and tenant migrations are separate.
- New tenant provisioning runs all current tenant migrations before the tenant becomes active.
- Existing tenant databases receive migrations through a controlled tenant migration command or deployment job.
- Failed tenant migrations must be visible in deployment logs and central tenant database health records.
- Destructive tenant migrations require backup, rollback, and data validation plans.

## SQLite Notes
- Keep schema close to the tenant database schema but adjust types for SQLite.
- Store sync metadata and queue tables locally.
- Use WAL mode for better app responsiveness.
- Maintain local indexes for invoice list, customer search, and pending sync views.
