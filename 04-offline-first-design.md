# Offline-First Design

## Purpose
Offline support is a core product requirement, not a secondary enhancement. Users must be able to continue billing work during poor connectivity and trust that their data will sync safely later.

## Offline-Capable Workflows
- Create, update, archive, and view customers.
- Create, update, archive, and view products or services.
- Create invoice drafts and issue invoices offline using local numbering policy.
- Record payments offline.
- View locally cached reports and balances.

## Local Storage Strategy
- Use SQLite for durable local data.
- Mirror the server domain tables closely enough to simplify sync.
- Store pending mutations in a sync queue table.
- Store local metadata separately from business data.
- Encrypt local storage where platform support allows.

## Local Record States
- `clean`: local record matches the server version.
- `pending_create`: created locally and waiting for server confirmation.
- `pending_update`: edited locally and waiting for sync.
- `pending_delete`: archived or deleted locally and waiting for sync.
- `conflicted`: server and local changes require resolution.
- `sync_failed`: last sync attempt failed and needs retry or user action.

## ID Strategy
- Clients create UUIDs for local records and idempotency keys.
- The server may use UUIDs as canonical IDs to avoid ID remapping complexity.
- If server IDs differ from local IDs, maintain a local ID mapping table.

## Sync Queue
Each queued operation should include:
- Operation ID and idempotency key.
- Tenant ID, device ID, user ID, entity type, and entity ID.
- Operation type: create, update, archive/delete, payment application.
- Payload snapshot.
- Base server version known by the client.
- Retry count, failure reason, and timestamps.

## Conflict Resolution
- Draft invoices: latest valid edit may win, with audit trail.
- Issued invoices: financial fields require strict conflict handling; never silently overwrite.
- Payments: idempotency key prevents duplicate payment records.
- Archived records: server validates whether archive/delete is still allowed.
- User-facing conflict screen is required when automatic resolution would change financial meaning.

## Recovery Process
- Sync queue survives app restart.
- Failed operations use exponential backoff.
- Users can retry failed operations.
- Administrators can inspect failed sync records.
- Support tooling should export local sync diagnostics without exposing secrets.
