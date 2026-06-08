# Roles and Permissions

## Roles
| Role | Description |
| --- | --- |
| Owner | Full tenant control, business settings, users, and all records. |
| Admin | Operational administration without ownership transfer. |
| Manager | Creates and manages billing records and reviews reports. |
| Staff | Creates customers, invoices, and payments within allowed scope. |
| Accountant | Reviews invoices, payments, reports, and exports. |
| Auditor | Read-only access to records and audit logs. |

## Permission Matrix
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

## Rules
- Owners cannot be removed unless another active owner exists.
- Auditors never mutate business records.
- Staff cannot change business settings or user roles.
- Permission checks happen on both client and server; server enforcement is authoritative.
- Offline actions are revalidated by the server during sync.

## Audit Events
- User invited, role changed, user deactivated.
- Invoice issued, cancelled, edited after issue, or marked overdue.
- Payment recorded or voided.
- Sync conflict resolved.
- Device trusted, revoked, or failed security validation.
