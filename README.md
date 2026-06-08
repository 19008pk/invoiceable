# Invoiceable Documentation

This folder contains the product and engineering specification for Invoiceable, an offline-first invoicing platform for small businesses. The backend architecture assumes Laravel with database-per-tenant tenancy.

## Reading Order
1. [Functional Requirements Document](FRD.md)
2. [Product Vision](01-product-vision.md)
3. [Functional Requirements](02-functional-requirements.md)
4. [System Architecture](03-system-architecture.md)
5. [Offline-First Design](04-offline-first-design.md)
6. [Database Design](05-database-design.md)
7. [API Specification](06-api-specification.md)
8. [UI/UX Requirements](07-ui-ux-requirements.md)
9. [Roles and Permissions](08-roles-and-permissions.md)
10. [Reporting Requirements](09-reporting-requirements.md)
11. [Security Design](10-security-design.md)
12. [Sync Engine Design](11-sync-engine-design.md)
13. [DevOps and Deployment](12-devops-deployment.md)
14. [Development Guidelines](13-development-guidelines.md)
15. [Phased Development Plan](14-roadmap.md)

## How to Use These Docs
- Product planning should start with the FRD, vision, requirements, UI/UX, and phased development plan.
- Backend and database implementation should start with architecture, database, API, security, and sync design.
- Frontend and client implementation should start with UI/UX, offline-first design, API, and sync engine design.
- Release planning should use the roadmap, DevOps, security, and reporting documents as acceptance gates.

## Application Code
- [Laravel API](apps/api/README.md)

## Current Scope
The MVP focuses on Laravel tenancy, database-per-tenant provisioning, authentication, business profile setup, customers, products/services, invoices, payments, reports, offline storage, sync, roles, and auditability. Inventory, accounting, tax/GST, analytics, and integrations are planned as later phases in the phased development plan.
