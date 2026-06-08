# Development Guidelines

## Repository Structure
Use a structure that keeps product, client, server, and shared domain logic easy to navigate.

```text
apps/
  web/
  desktop/
  mobile/
  api/
packages/
  domain/
  ui/
  api-client/
  sync/
docs/
  product/
  architecture/
  security/
```

## Naming Conventions
- Use clear domain names: `Customer`, `Invoice`, `InvoiceItem`, `Payment`, `SyncOperation`.
- Use `tenantId` for central membership, routing, provisioning, diagnostics, and tenancy context.
- Use `tenant` language for the platform account/business boundary.
- Use `organization` only for tenant profile fields shown to users, such as business name, address, and branding.
- Use snake_case in database columns and JSON only if the API convention chooses it explicitly.
- Avoid ambiguous terms like account when tenant, customer, or ledger is meant.

## Git Workflow
- Use short-lived feature branches.
- Keep commits focused and reviewable.
- Include migration, API, and client changes in the same feature branch when they are coupled.
- Do not merge without tests for changed business rules.

## Branching Strategy
- `main`: production-ready.
- `develop` or integration branch: optional, only if the team needs it.
- `feature/<scope>`: feature work.
- `fix/<scope>`: bug fixes.
- `release/<version>`: release stabilization where needed.

## Code Review Checklist
- Laravel tenant context is resolved before tenant database access.
- Tenant isolation is enforced through database-per-tenant boundaries and authorization.
- Permission checks are server-side.
- Financial calculations are deterministic and tested.
- Offline and sync behavior is documented for changed entities.
- Errors are user-readable and machine-readable.
- Audit events exist for sensitive actions.

## Testing Standards
- Unit tests for validation, totals, permissions, and sync conflict rules.
- Integration tests for API endpoints and database constraints.
- Integration tests for tenant resolution, tenant database switching, and tenant migration behavior.
- End-to-end tests for invoice creation, payment recording, and sync recovery.
- Migration tests for schema changes.
- Manual QA checklist for desktop offline behavior.

## Documentation Standards
- Update these docs when core product rules change.
- Keep API examples current with implemented contracts.
- Record architectural decisions when major stack or sync choices change.
- Prefer concise, decision-oriented documentation over broad placeholders.
