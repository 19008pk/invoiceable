# Invoiceable Product Vision

## Purpose
Invoiceable is an offline-first invoicing and payments platform for small and growing businesses that need reliable billing on web, desktop, and mobile. The product should let users create customers, manage products and services, issue invoices, record payments, and review receivables even when internet connectivity is poor.

## Target Audience
- Small businesses, freelancers, service providers, and local retailers.
- Teams that issue invoices from multiple devices or locations.
- Businesses that need simple role-based access without a full accounting suite.
- Accountants or auditors who need read-only access to billing records.

## Problem Statement
Many small businesses depend on spreadsheets or online-only invoicing tools. These workflows break down when users work offline, share devices, need auditability, or must reconcile payments across branches. Invoiceable solves this by combining simple invoicing with durable local storage, controlled sync, and a clear audit trail.

## Product Goals
- Make invoice creation fast and reliable across web, desktop, and mobile.
- Support offline invoice creation, update, delete drafts, and payment capture.
- Keep customer, product, invoice, and payment data consistent across devices.
- Provide clear outstanding balance, sales, and payment reports.
- Enforce database-per-tenant isolation, role permissions, encryption, and audit logging.

## Key Differentiators
- Offline-first desktop and mobile workflows.
- Local SQLite data model aligned with the server schema.
- Explicit sync queue with conflict handling and recovery.
- Simple permissions model for owners, staff, managers, accountants, and auditors.
- Future-ready roadmap for inventory, accounting, GST/tax, and analytics.

## MVP Scope
- Authentication, tenant provisioning, and business profile setup.
- Customer and product/service management.
- Invoice creation, editing, cancellation, PDF/export, and status tracking.
- Payment recording and outstanding balance tracking.
- Offline local storage and sync for core billing workflows.
- Dashboard, sales, payment, and receivables reports.
- Role-based access control and audit logs.

## Future Scope
- Inventory and stock movement.
- Accounting ledger integration.
- Tax/GST workflows and return-ready exports.
- Advanced analytics and forecasting.
- Payment gateway integrations.
- Multi-branch controls and approval workflows.

## Non-Goals
- Full double-entry accounting in the MVP.
- Payroll, HR, or expense management.
- Marketplace or e-commerce storefront features.
- Complex ERP workflows.
- Public API marketplace integrations before core sync stability is proven.
