# Invoiceable Functional Requirements Document

## 1. Document Overview
### 1.1 Purpose
This Functional Requirements Document defines the expected behavior, scope, roles, workflows, and acceptance criteria for Invoiceable, an offline-first invoicing and payments application for small businesses.

### 1.2 Product Summary
Invoiceable enables businesses to manage customers, products/services, invoices, payments, receivables, reports, and audit history across web, desktop, and mobile clients. The product is designed for reliable billing even when users have limited or no internet connectivity.

### 1.3 Architecture Assumption
The backend will be built in Laravel using a database-per-tenant tenancy model.

- A central landlord database stores platform data such as users, tenants, domains, memberships, subscriptions, invitations, and tenant provisioning state.
- Each tenant receives a separate business database for customers, products/services, invoices, payments, devices, sync operations, reports, and audit logs.
- Offline-capable clients use local SQLite storage and sync with the resolved tenant database through Laravel APIs.

## 2. Business Objectives
- Provide a simple invoicing system for small businesses, freelancers, service providers, and local retailers.
- Allow users to create invoices, record payments, and review outstanding balances with minimal friction.
- Support offline-first workflows for desktop and mobile users.
- Enforce strong tenant isolation through separate tenant databases.
- Preserve financial auditability for invoices, payments, users, devices, and sync activity.
- Provide a foundation for future inventory, accounting, tax/GST, analytics, and integrations.

## 3. Scope
### 3.1 MVP In Scope
- Laravel tenancy and tenant provisioning.
- Authentication and session management.
- Tenant/business profile setup.
- User invitations, roles, and permissions.
- Customer management.
- Product and service management.
- Invoice creation, editing, issuing, cancellation, export, and status tracking.
- Payment recording, voiding, and receivables tracking.
- Dashboard, sales, payment, and outstanding reports.
- Offline local storage for core billing workflows.
- Sync queue, sync APIs, conflict detection, and recovery.
- Audit logs and device trust.
- Basic in-app notifications.

### 3.2 Future Scope
- Inventory and stock movement.
- Accounting exports and ledger-oriented workflows.
- Tax/GST workflows and return-ready exports.
- Advanced analytics and forecasting.
- Payment gateway integrations.
- Email/SMS invoice delivery.
- Public APIs and webhooks.
- Multi-branch controls and approval workflows.

### 3.3 Out of Scope for MVP
- Full double-entry accounting.
- Payroll, HR, or expense management.
- Marketplace or e-commerce storefront functionality.
- Complex ERP workflows.
- Public API marketplace integrations before sync stability is proven.

## 4. User Roles
| Role | Description |
| --- | --- |
| Owner | Full tenant control, business settings, users, roles, billing records, reports, audit logs, and sync administration. |
| Admin | Operational administration without ownership transfer. |
| Manager | Creates and manages billing records and reviews reports. |
| Staff | Creates customers, invoices, and payments within allowed scope. |
| Accountant | Reviews invoices, payments, reports, exports, and audit-relevant financial data. |
| Auditor | Read-only access to records and audit logs. |

## 5. Permission Summary
| Module | Owner | Admin | Manager | Staff | Accountant | Auditor |
| --- | --- | --- | --- | --- | --- | --- |
| Business settings | Full | Edit | View | None | View | View |
| Users and roles | Full | Manage | View | None | None | View |
| Customers | Full | Full | Full | Create/Edit/View | View | View |
| Products/services | Full | Full | Full | View | View | View |
| Invoices | Full | Full | Full | Create/Edit/View | View/Export | View |
| Payments | Full | Full | Full | Create/View | View/Export | View |
| Reports | Full | Full | Full | Limited | Full | View |
| Audit logs | Full | View | None | None | View | View |
| Sync administration | Full | Full | Retry own scope | Retry own scope | View | View |

## 6. Functional Requirements
### 6.1 Authentication
#### Description
Users must be able to securely access the application and maintain sessions across supported clients.

#### Requirements
- Users can sign in with email and password.
- Users can sign out from the current device.
- Sessions can be refreshed according to server policy.
- Password reset uses expiring, single-use tokens.
- Failed login attempts are rate limited.
- Offline access is allowed only after a previously valid local session.
- Sensitive actions may require re-authentication.

#### Acceptance Criteria
- Invalid credentials do not reveal whether an email exists.
- Expired sessions cannot access protected APIs.
- Revoked or inactive users cannot access tenant data.
- Offline users cannot exceed locally permitted capabilities and are revalidated during sync.

### 6.2 Tenant Provisioning and Business Profile
#### Description
Each business account is represented as a tenant with its own database.

#### Requirements
- The system creates a tenant record in the central database.
- The system provisions a separate tenant database.
- Tenant migrations run before the tenant becomes active.
- Default tenant settings are seeded during provisioning.
- Owners can manage business profile details including name, address, logo, contact details, currency, tax defaults, invoice numbering, and invoice templates.
- Tenant resolution supports the chosen routing strategy, such as subdomain, custom domain, route parameter, or selected tenant context.

#### Acceptance Criteria
- A new tenant cannot use business workflows until provisioning succeeds.
- Tenant data is read from and written to only the resolved tenant database.
- Failed provisioning is visible to administrators and can be retried safely.
- Business profile changes are audited.

### 6.3 User and Role Management
#### Description
Owners and admins can manage tenant users and permissions.

#### Requirements
- Owners/admins can invite users to a tenant.
- Invited users can accept invitations and join the tenant.
- Owners/admins can assign roles.
- Owners/admins can deactivate users.
- The last active owner cannot be removed or demoted.

#### Acceptance Criteria
- Role changes apply to future online actions immediately.
- Offline clients apply permission changes after reconnecting and syncing.
- User invitations and role changes create audit events.

### 6.4 Customer Management
#### Description
Users can create and manage customer records used for invoices, payments, and reports.

#### Requirements
- Users with permission can create, view, edit, search, and archive customers.
- Required customer field: display name.
- Optional fields include phone, email, billing address, shipping address, tax identifier, notes, and credit terms.
- Customers with invoices cannot be hard deleted.
- Customer balances are calculated from invoices and payments.

#### Acceptance Criteria
- Archived customers remain visible on historical invoices.
- Customer search supports name, phone, email, and tax identifier where available.
- Customer updates sync correctly across devices.

### 6.5 Product and Service Management
#### Description
Users can manage billable products and services used in invoice line items.

#### Requirements
- Users with permission can create, view, edit, search, and archive products/services.
- Required fields include name, type, and unit price.
- Optional fields include description, unit, SKU/code, tax category, and active status.
- Invoice line items preserve product/service name, price, discount, and tax values at invoice time.

#### Acceptance Criteria
- Archived products/services cannot be selected for new invoice lines by default.
- Historical invoices are not changed when product/service master data changes.

### 6.6 Invoice Management
#### Description
Users can create, edit, issue, cancel, export, and track invoices.

#### Requirements
- Users can create draft invoices.
- Users can add, edit, and remove invoice line items while the invoice is a draft.
- Invoices support customer, invoice date, due date, line items, quantity, unit price, discount, tax, notes, and terms.
- Issued invoices receive an immutable invoice number.
- Invoice statuses include `draft`, `issued`, `partially_paid`, `paid`, `overdue`, and `cancelled`.
- Paid or partially paid invoices cannot be deleted.
- Invoice totals are calculated from line items, discounts, taxes, and payments.
- Users can preview and export invoice PDFs.
- Users can cancel issued invoices where business rules allow.

#### Acceptance Criteria
- Draft invoices can be edited freely.
- Issued invoice financial edits are restricted and audited.
- Invoice totals are deterministic and tested.
- Invoice status updates automatically after payment changes.
- Offline-created invoices use local IDs/idempotency keys until confirmed by the server.

### 6.7 Payment Management
#### Description
Users can record payments against invoices and track receivables.

#### Requirements
- Users with permission can record payments against issued invoices.
- Payment fields include invoice, amount, method, payment date, reference number, and notes.
- Payment methods include cash, bank transfer, card, cheque, UPI/other, and adjustment.
- Payments can be voided by permitted users.
- Voiding a payment recalculates invoice balance and status.

#### Acceptance Criteria
- Payment amount cannot exceed invoice outstanding amount unless overpayment handling is enabled.
- Duplicate payments are prevented through idempotency keys.
- Payment creation and voiding create audit events.

### 6.8 Reporting
#### Description
Reports give users visibility into sales, payments, receivables, and operational status.

#### Requirements
- Dashboard shows total sales, outstanding receivables, overdue invoice count/amount, recent invoices, recent payments, and sync failure count where permitted.
- Sales reports filter by date range, customer, product/service, invoice status, discount, and tax summary.
- Payment reports filter by date range, method, customer, and voided status.
- Outstanding reports include receivables aging, overdue invoices, partially paid invoices, and due-soon invoices.
- Reports can be exported as CSV and PDF for MVP.

#### Acceptance Criteria
- Report totals reconcile against invoice and payment records.
- Cancelled invoices are excluded from sales totals unless explicitly selected.
- Voided payments are excluded from payment totals unless explicitly selected.
- Report exports enforce the same permissions as report viewing.

### 6.9 Notifications
#### Description
Notifications inform users about important business and system events.

#### Requirements
- MVP supports in-app notifications.
- Users receive notifications for overdue invoices where configured.
- Users receive notifications for failed sync operations.
- Users receive notifications for invitation status and critical account events.

#### Acceptance Criteria
- Failed sync notifications identify the affected record and available recovery action.
- Notification visibility follows user permissions.

### 6.10 Offline-First Workflows
#### Description
Core billing workflows must continue without internet access.

#### Requirements
- Users can create, update, archive, and view customers offline.
- Users can create, update, archive, and view products/services offline.
- Users can create invoice drafts and issue invoices offline according to local numbering policy.
- Users can record payments offline.
- Users can view locally cached reports and balances.
- Local data is stored in SQLite.
- Pending mutations are stored in a durable sync queue.
- Local records show sync states such as clean, pending create, pending update, pending delete, conflicted, and sync failed.

#### Acceptance Criteria
- Offline changes persist after app restart.
- Users can see which records are pending sync.
- Sync failures can be retried or reviewed manually.
- Offline actions are revalidated by the server during sync.

### 6.11 Sync Engine
#### Description
The sync engine keeps local SQLite data and the resolved tenant database consistent.

#### Requirements
- Push local mutations before pulling server changes.
- Pull server changes using server-issued cursors.
- Use idempotency keys for writes.
- Use per-record versions for conflict detection.
- Sync requests run inside authenticated Laravel tenant context.
- Queue jobs that touch tenant data carry tenant identity and reinitialize tenancy before execution.
- Conflicts are detected and surfaced to users when automatic resolution would change financial meaning.

#### Acceptance Criteria
- Duplicate invoices and duplicate payments are prevented.
- Issued invoice financial conflicts are not silently overwritten.
- Failed operations use retry policy with backoff.
- Sync diagnostics are available without exposing secrets.

### 6.12 Device Trust
#### Description
Offline-capable devices must be registered and controlled.

#### Requirements
- Devices using offline sync are registered.
- Device records include device ID, user ID, tenant ID, last seen time, app version, and sync cursor.
- Owners/admins can revoke trusted devices.
- Revoked devices cannot push or pull after the server recognizes revocation.

#### Acceptance Criteria
- Device registration is audited.
- Device revocation is audited.
- Revoked devices cannot sync tenant data.

### 6.13 Audit Logs
#### Description
The system must preserve important financial, security, and administrative events.

#### Requirements
- Audit logs are append-only.
- Audit logs capture actor, tenant, device, entity, action, timestamp, and before/after metadata where appropriate.
- Events include user invitation, role change, user deactivation, invoice issue/cancel/edit after issue, payment record/void, sync conflict resolution, and device trust changes.

#### Acceptance Criteria
- Normal users cannot delete financial audit events.
- Auditors can view audit logs but cannot mutate business records.
- Audit logs preserve tenant boundaries.

## 7. Non-Functional Requirements
### 7.1 Security
- Use TLS for all network communication.
- Use secure password hashing.
- Use refresh token rotation.
- Store client tokens securely where platform support allows.
- Encrypt local sensitive data where platform support allows.
- Keep secrets out of logs, crash reports, diagnostics, and exports.
- Store tenant database connection secrets securely.

### 7.2 Tenant Isolation
- Central records identify which users can access which tenants.
- Tenant business data lives in separate databases.
- Tenant database connections are selected only after tenant resolution and authorization.
- Support/admin impersonation must be explicit, audited, time-limited, and disabled by default.
- Tenant backups, exports, logs, diagnostics, and restores must preserve tenant boundaries.

### 7.3 Performance
- Invoice list, customer search, product search, and dashboard views should remain responsive for typical small-business data volumes.
- Local SQLite indexes must support common offline searches and pending sync views.
- Reports should use appropriate indexes and avoid cross-tenant queries.

### 7.4 Reliability
- Sync queue survives app restart.
- Tenant provisioning is idempotent.
- Tenant migrations are tracked and observable.
- Database backups support tenant-level restore.
- Every write operation uses an idempotency key.

### 7.5 Observability
- Monitor API latency, job failures, sync failures, central database health, tenant database health, tenant provisioning failures, and tenant migration failures.
- Error tracking should cover backend and clients.
- Logs must not expose secrets or sensitive local diagnostics.

## 8. Data Requirements
### 8.1 Central Database
Central entities include:
- `users`
- `tenants`
- `tenant_domains`
- `tenant_users`
- `invitations`
- `subscriptions`
- `tenant_database_connections`

### 8.2 Tenant Database
Tenant entities include:
- `tenant_settings`
- `devices`
- `customers`
- `products`
- `invoices`
- `invoice_items`
- `payments`
- `sync_operations`
- `audit_logs`

### 8.3 Local SQLite Database
Local SQLite stores:
- Local copies of tenant business records required for offline workflows.
- Sync queue records.
- Sync metadata and cursors.
- Local record states.
- Local ID mapping if server IDs differ from client-generated IDs.

## 9. External Interfaces
### 9.1 Clients
- Web client: React + TypeScript.
- Desktop client: Tauri + React + SQLite.
- Mobile client: React Native.

### 9.2 Backend
- Laravel API under versioned routes such as `/api/v1`.
- Tenant APIs require authenticated user, active tenant membership, and resolved tenant context.
- Sync APIs are separate from ordinary CRUD APIs.

### 9.3 Storage and Infrastructure
- Redis for queues, rate limits, background jobs, and caching where applicable.
- S3-compatible storage for invoice PDFs, logos, exports, and attachments.
- Sentry or equivalent for error monitoring.

## 10. MVP Phased Delivery
1. Product and technical foundation.
2. Laravel tenancy, tenant provisioning, authentication, users, roles, and audit logs.
3. Customer and product/service master data.
4. Online invoice workflow.
5. Payments and receivables.
6. Reporting basics.
7. Desktop local SQLite storage.
8. Sync queue and sync APIs.
9. Conflict handling and sync recovery.
10. MVP hardening, testing, deployment, and pilot release.

## 11. Acceptance Gates
- Tenant isolation is verified through tests for tenant resolution and tenant database switching.
- Core financial calculations are deterministic and tested.
- Invoice and payment workflows are covered by automated tests.
- Offline create/update/archive/payment workflows sync successfully.
- Sync conflicts are surfaced and recoverable.
- Security review covers tenancy, permissions, local storage, and sync endpoints.
- Reports reconcile with invoice and payment records.
- Backups and tenant-level restore procedures are tested.
- Monitoring and alerting are configured for production.

## 12. Open Decisions
- Final tenant resolution strategy: subdomain, custom domain, route parameter, selected tenant context, or combination.
- Final server database engine: PostgreSQL or MySQL.
- Laravel tenancy package or custom tenancy implementation.
- Invoice numbering behavior for offline-issued invoices.
- Whether mobile MVP is online-first or fully offline-capable.
- Payment gateway priority for post-MVP integration.
