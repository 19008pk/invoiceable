# Sync Engine Design

## Purpose
The sync engine keeps a device's local SQLite data and the resolved tenant database consistent while allowing users to work offline. It must be predictable, observable, and conservative around financial records.

## Sync Model
- Push local mutations first.
- Pull server changes after successful or partially successful push.
- Use server-issued sync cursors for incremental pull.
- Use per-record versions for conflict detection.
- Use operation idempotency keys to prevent duplicate creates and payments.
- Sync requests always run inside an authenticated Laravel tenant context.

## Push Sync
The client sends pending operations ordered by creation time and dependency:
1. Tenant settings and reference data.
2. Customers.
3. Products/services.
4. Invoices.
5. Payments.

Each operation includes entity type, operation type, payload, base version, idempotency key, device ID, and local timestamp.
The server writes accepted operations to the current tenant database and records central diagnostics only when needed for platform support.

## Pull Sync
The server returns changes since the last cursor:
- Created, updated, archived, or deleted records.
- New server versions.
- Conflict markers.
- Updated permissions and device trust state.
- New sync cursor.

If a user loses access to a tenant or the tenant is suspended, pull sync must return a tenant access error and stop local mutation replay.

## Conflict Rules
- If local base version equals server version, apply the mutation.
- If server version has changed, compare changed fields.
- Non-overlapping customer/product edits may merge automatically.
- Invoice financial field conflicts require manual review after issue.
- Payment duplicates are rejected using idempotency keys.
- Deleted or archived server records cannot be silently recreated by stale offline updates.

## Retry Policy
- Retry transient network and server errors with exponential backoff.
- Do not retry validation or permission failures without user action.
- Keep retry count and last error in the local sync queue.
- Surface repeated failures in Sync Center.

## Failed Sync Recovery
- Users can retry failed operations.
- Administrators can review conflicted operations.
- The client can export a redacted diagnostic bundle.
- Server support tooling can inspect sync operation history by device and entity.

## Version Tracking
- Synced records maintain `version`.
- Pull cursors track the server change stream.
- Sync operations track acceptance, rejection, conflict, or retry state.
- Device records track last successful push and pull timestamps.
