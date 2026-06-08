# Phased Development Plan

## Purpose
This plan sequences Invoiceable from project setup to a stable offline-first MVP, then into inventory, accounting, tax/GST, analytics, and integrations. Each phase should produce a usable increment and should not depend on unfinished future phases.

## Phase 0: Product and Technical Foundation
### Goal
Convert the product idea into implementation-ready decisions and create the engineering base.

### Deliverables
- Finalize MVP scope, non-goals, and release criteria.
- Confirm Laravel as the backend stack, including tenancy approach, tenant resolution strategy, central database, tenant database engine, queue, and storage.
- Create repository structure and development conventions.
- Define central database and tenant database naming conventions.
- Define separate central and tenant migration workflows.
- Define API response shape, error codes, and authentication model.
- Define tenant provisioning, tenant database creation, and tenant database migration process.
- Create initial design system foundations: typography, colors, spacing, forms, tables, dialogs, and navigation.
- Create local development setup with database, Redis/queue where needed, and seed data.

### Exit Criteria
- Developers can run the project locally.
- The core architecture decisions are documented.
- The team can build central migrations, tenant migrations, API endpoints, and client screens consistently.

## Phase 1: Laravel Tenancy and Core Platform
### Goal
Build the secure Laravel tenancy base that every later module depends on.

### Deliverables
- Authentication: login, logout, refresh, password reset.
- Tenant registration and provisioning.
- Tenant database creation, tenant migration execution, and provisioning status tracking.
- Tenant resolution by subdomain, custom domain, route parameter, or selected tenant context.
- Organization/business profile settings inside the tenant database.
- User invitations and membership management.
- Role and permission enforcement.
- Device registration model for offline-capable clients.
- Audit log foundation.
- Basic app shell: dashboard layout, navigation, settings, empty states.

### Exit Criteria
- Users can sign in, belong to a tenant, and access only permitted tenant data.
- New tenants can be provisioned with a separate database and default settings.
- Tenant database connection switching is tested.
- Owners/admins can manage users and roles.
- Security and audit events exist for sensitive account activity.

## Phase 2: Master Data
### Goal
Build the reusable business records required before invoices can work.

### Deliverables
- Customer CRUD with archive behavior.
- Product/service CRUD with archive behavior.
- Customer search and detail views.
- Product/service search and detail views.
- Server-side validation and tenant database isolation for all master data.
- Basic import/export can be considered if it does not delay invoicing.

### Exit Criteria
- Users can manage customers and billable items.
- Archived records remain available to existing invoices.
- Master data APIs and UI are stable enough for invoice creation.

## Phase 3: Invoice MVP
### Goal
Deliver the first complete billing workflow online.

### Deliverables
- Invoice draft creation and editing.
- Line items, discounts, taxes, totals, and due dates.
- Invoice numbering and issue flow.
- Invoice statuses: draft, issued, partially_paid, paid, overdue, cancelled.
- Invoice list, filters, detail view, and PDF/export.
- Invoice business rules and audit events.
- Basic dashboard metrics from invoice data.

### Exit Criteria
- Users can create, issue, view, cancel, and export invoices.
- Financial totals are deterministic and tested.
- Issued invoice mutation rules are enforced.

## Phase 4: Payments and Receivables
### Goal
Complete the core money-tracking workflow.

### Deliverables
- Record payments against invoices.
- Payment methods, reference number, payment date, and notes.
- Void payment flow with audit event.
- Automatic invoice status recalculation.
- Outstanding balance and overdue tracking.
- Receivables dashboard widgets.
- Sales, payment, and outstanding report foundations.

### Exit Criteria
- Users can track paid, partially paid, and overdue invoices.
- Payment totals reconcile with invoice balances.
- Reports match invoice and payment records.

## Phase 5: Offline-First Desktop MVP
### Goal
Make the core billing workflows reliable on desktop without connectivity.

### Deliverables
- Tauri desktop shell.
- Local SQLite schema for customers, products, invoices, payments, and sync metadata.
- Local-first invoice, customer, product, and payment workflows.
- Sync queue for create, update, archive/delete, and payment operations.
- Local record states: clean, pending, failed, conflicted.
- Sync Center UI with pending operations, retry, and last sync status.
- Offline session handling and local storage security controls.

### Exit Criteria
- Users can create customers, products, invoices, and payments offline.
- Local changes persist across app restart.
- Pending changes are visible to users.
- The app can recover from common failed sync scenarios.

## Phase 6: Sync Engine Hardening
### Goal
Move from basic sync to production-grade sync behavior.

### Deliverables
- Push sync with idempotency keys.
- Pull sync with server cursors.
- Per-record version checks.
- Conflict detection and documented conflict resolution rules.
- Retry policy with exponential backoff.
- Device revocation enforcement.
- Sync operation logs and diagnostics.
- Integration tests for offline create, update, delete/archive, and payment replay.

### Exit Criteria
- Duplicate invoices and duplicate payments are prevented.
- Conflicts are surfaced instead of silently corrupting financial records.
- Sync failures are observable and recoverable.
- Desktop offline MVP is safe for pilot users.

## Phase 7: Web and Mobile Stabilization
### Goal
Bring platform coverage to a polished release level.

### Deliverables
- Web app parity for online workflows.
- Mobile app for customer lookup, invoice viewing, quick invoice creation, and payment capture.
- Responsive layouts and mobile-specific navigation.
- Shared API client, domain validation, and formatting utilities.
- Cross-platform QA for invoice and payment workflows.

### Exit Criteria
- Web, desktop, and mobile follow the same business rules.
- Core screens are usable on supported viewports.
- Platform-specific limitations are documented.

## Phase 8: MVP Release Hardening
### Goal
Prepare the product for production use.

### Deliverables
- End-to-end tests for authentication, customers, products, invoices, payments, reports, and sync.
- Security review of Laravel tenancy, tenant database isolation, permissions, local storage, and sync endpoints.
- Backup and restore drill.
- Monitoring, logging, alerts, and error tracking.
- Production deployment pipeline.
- User acceptance testing checklist.
- Release notes and support diagnostics.

### Exit Criteria
- MVP can be deployed and supported.
- Critical workflows have automated test coverage.
- Operational monitoring is in place.
- Known limitations are documented.

## Phase 9: Inventory
### Goal
Add stock-aware product workflows after invoice stability.

### Deliverables
- Stock quantity tracking.
- Stock adjustments.
- Low-stock alerts.
- Invoice-driven stock reduction.
- Inventory reports.
- Offline sync support for stock-affecting operations.

### Exit Criteria
- Inventory movements reconcile with invoice activity.
- Stock conflicts are handled safely during sync.

## Phase 10: Accounting
### Goal
Add accountant-friendly workflows without turning the MVP into a full ERP.

### Deliverables
- Customer statements.
- Credit notes and adjustments.
- Ledger-ready exports.
- Chart-of-accounts mapping.
- Accountant review workflows.

### Exit Criteria
- Accountants can reconcile invoice and payment activity.
- Exports are accurate and permission controlled.

## Phase 11: Tax and GST
### Goal
Support jurisdiction-specific tax workflows.

### Deliverables
- Tax profile setup.
- Tax category mapping.
- GST/tax invoice templates where required.
- Tax summary reports.
- Return-ready exports.

### Exit Criteria
- Tax values reconcile with invoice records.
- Tax reports and exports match configured tax rules.

## Phase 12: Analytics and Integrations
### Goal
Extend product value after the transactional system is stable.

### Deliverables
- Sales trends and forecasting.
- Customer payment behavior insights.
- Product/service performance analytics.
- Payment gateway integrations.
- Email/SMS invoice delivery.
- Accounting software exports.
- Public API and webhooks.

### Exit Criteria
- Integrations have retry, audit, and failure handling.
- Analytics are based on reconciled source data.

## Recommended MVP Build Order
1. Foundation and repository setup.
2. Laravel tenancy, tenant provisioning, authentication, users, roles, and audit logs.
3. Customers and products/services.
4. Online invoice workflow.
5. Payments and receivables.
6. Reporting basics.
7. Desktop local SQLite storage.
8. Sync queue and sync APIs.
9. Conflict handling and sync recovery.
10. MVP hardening, testing, deployment, and pilot release.

## Delivery Principles
- Stabilize offline sync before adding inventory, accounting, or tax complexity.
- Preserve financial auditability before optimizing convenience.
- Build each phase so it can ship useful value independently.
- Treat reporting accuracy as a release gate.
- Treat security, permissions, tenant resolution, and tenant database isolation as foundation work, not cleanup work.
