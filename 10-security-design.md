# Security Design

## Security Goals
- Protect tenant data across server, client, and sync boundaries.
- Prevent unauthorized financial record changes.
- Preserve auditability for invoices, payments, roles, and devices.
- Reduce risk from lost devices and offline local data.
- Ensure Laravel tenancy is initialized before tenant database access.

## Authentication
- Use secure password hashing on the server.
- Support refresh tokens with rotation.
- Store client tokens securely using platform-specific secure storage where available.
- Require re-authentication for sensitive actions when risk is elevated.

## Authorization
- Enforce tenant membership and role permissions on every tenant API request.
- Never trust client-side permission checks.
- Revalidate offline-created actions during sync.
- Deny unresolved or inactive tenant access by default.
- Keep central-database policies separate from tenant-database policies.
- Queue jobs, notifications, reports, exports, and scheduled tasks must reinitialize tenant context before touching tenant data.

## Encryption
- Use TLS for all network communication.
- Encrypt sensitive local storage where platform support allows.
- Keep secrets out of logs, crash reports, local diagnostics, and exported sync data.
- Encrypt server backups and object storage.
- Store tenant database connection secrets securely and never expose them to clients.

## Device Trust
- Register devices that use offline sync.
- Track device ID, user ID, tenant ID, last seen time, app version, and sync cursor.
- Allow owners/admins to revoke devices.
- Revoked devices cannot push or pull sync data after server recognition.

## Offline Security
- Offline access requires a previously valid authenticated session.
- Local session expiration should be enforced where possible.
- Sync operations are signed or authenticated with valid device/session credentials.
- Offline permission changes are applied once the client reconnects.

## Audit Logs
- Audit logs are append-only.
- Logs capture actor, tenant, device, entity, action, timestamp, and before/after metadata where appropriate.
- Financial audit events cannot be deleted by normal users.

## Tenant Isolation
- Central records identify which users can access which tenants.
- Tenant business data lives in separate databases.
- Tenant database connections are selected only after tenant resolution and authorization.
- Support/admin impersonation must be explicit, audited, time-limited, and disabled by default.
- Database backups, exports, logs, and diagnostics must preserve tenant boundaries.

## Rate Limiting and Abuse Protection
- Rate limit authentication, password reset, exports, and sync push endpoints.
- Detect repeated sync conflicts or duplicate idempotency keys.
- Alert administrators on suspicious role, device, or payment activity.
