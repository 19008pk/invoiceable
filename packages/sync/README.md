# @invoiceable/sync

Offline-first sync engine for Invoiceable applications (desktop and mobile).

## Purpose

Provides a robust queue-based system for:
- Capturing local changes while offline
- Queueing operations for sync
- Automatic retry with exponential backoff
- Conflict resolution
- Sync status tracking

## Core Concepts

### Sync Operation
Represents a single change (create, update, delete) to be synced.

```typescript
interface SyncOperation {
  id: string;                    // Unique operation ID
  type: 'create' | 'update' | 'delete';
  entity: string;                // Entity type (e.g., 'invoice')
  entityId: string;              // Entity ID
  data: Record<string, unknown>; // Operation data
  timestamp: number;             // When created
  synced: boolean;               // Whether synced to server
  attempts: number;              // Number of sync attempts
  lastAttemptAt?: number;        // Last attempt timestamp
  error?: string;                // Error message if failed
}
```

### Sync Status
Current state of the sync engine.

```typescript
interface SyncStatus {
  isSyncing: boolean;     // Currently syncing
  lastSyncAt?: number;    // Last successful sync
  pendingChanges: number; // Number of pending operations
  failedOperations: number; // Number of failed operations
}
```

## Usage

### Basic Setup

```typescript
import { syncEngine } from '@invoiceable/sync';

// Initialize with handlers
syncEngine = new SyncEngine(
  async (operations) => {
    // Send operations to API
    await api.sync.push(operations);
  },
  (error, operation) => {
    // Handle sync errors
    console.error(`Failed to sync ${operation.id}:`, error);
  }
);

// Start automatic sync every 30 seconds
syncEngine.startAutoSync(30000);
```

### Queue Operations

```typescript
import { syncEngine } from '@invoiceable/sync';

// Queue a create operation
const opId = syncEngine.queueOperation({
  type: 'create',
  entity: 'invoice',
  entityId: 'new-invoice-id',
  data: {
    customerId: 'customer-1',
    amount: 1000,
    status: 'draft',
  },
});

// Queue an update
syncEngine.queueOperation({
  type: 'update',
  entity: 'invoice',
  entityId: 'invoice-123',
  data: {
    status: 'sent',
  },
});

// Queue a delete
syncEngine.queueOperation({
  type: 'delete',
  entity: 'invoice',
  entityId: 'invoice-456',
  data: {},
});
```

### Manual Sync

```typescript
import { syncEngine } from '@invoiceable/sync';

// Trigger sync manually
await syncEngine.sync();
```

### Check Status

```typescript
import { syncEngine } from '@invoiceable/sync';

const status = syncEngine.getStatus();
console.log(`Pending changes: ${status.pendingChanges}`);
console.log(`Is syncing: ${status.isSyncing}`);
console.log(`Last sync: ${status.lastSyncAt}`);
```

### Get Pending Operations

```typescript
import { syncEngine } from '@invoiceable/sync';

const pending = syncEngine.getPendingOperations();
pending.forEach((op) => {
  console.log(`${op.type} ${op.entity} ${op.entityId}`);
});
```

### Clean Up

```typescript
import { syncEngine } from '@invoiceable/sync';

// Remove specific operation
syncEngine.clearOperation(operationId);

// Remove all synced operations
syncEngine.clearSyncedOperations();

// Remove all operations
syncEngine.clearAllOperations();

// Stop automatic sync
syncEngine.stopAutoSync();
```

## Real-World Example

### Desktop App with Offline Support

```typescript
import { syncEngine } from '@invoiceable/sync';
import { api } from '@invoiceable/api-client';

// Initialize sync engine
const engine = new SyncEngine(
  // On sync: push changes to server
  async (operations) => {
    await api.sync.pushChanges(operations);
    // Fetch updates from server
    const updates = await api.sync.pullChanges();
    applyRemoteUpdates(updates);
  },
  // On error: log and notify user
  (error, operation) => {
    console.error(`Sync failed: ${operation.id}`, error);
    notifyUser(`Failed to sync ${operation.entity}. Will retry later.`);
  }
);

// Start auto sync
engine.startAutoSync(30000);

// When user creates invoice offline
async function createInvoiceOffline(data) {
  const invoice = createLocalInvoice(data);
  
  // Queue sync operation
  engine.queueOperation({
    type: 'create',
    entity: 'invoice',
    entityId: invoice.id,
    data: invoice,
  });

  // Show optimistic UI update
  addInvoiceToList(invoice);
  
  // Auto sync will handle sending to server
}

// Listen to network status
import NetInfo from '@react-native-community/netinfo';

NetInfo.addEventListener(({ isConnected }) => {
  if (isConnected) {
    // Force sync when coming online
    engine.sync();
  }
});
```

## Conflict Resolution

```typescript
import {
  ConflictResolution,
  DefaultConflictHandler
} from '@invoiceable/sync';

class CustomConflictHandler {
  resolve(local: unknown, remote: unknown, field: string): unknown {
    if (field === 'status') {
      // Remote status wins for critical fields
      return remote;
    }
    // Local version wins for others
    return local;
  }
}
```

## Building

```bash
npm run build
```

Generates TypeScript definitions and JavaScript output in `dist/`.

## Testing

```bash
npm test
```
