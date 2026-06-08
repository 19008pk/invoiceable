export interface SyncOperation {
  id: string;
  type: 'create' | 'update' | 'delete';
  entity: string;
  entityId: string;
  data: Record<string, unknown>;
  timestamp: number;
  synced: boolean;
  attempts: number;
  lastAttemptAt?: number;
  error?: string;
}

export interface SyncStatus {
  isSyncing: boolean;
  lastSyncAt?: number;
  pendingChanges: number;
  failedOperations: number;
}

export class SyncEngine {
  private operations: Map<string, SyncOperation> = new Map();
  private isSyncing = false;
  private lastSyncAt?: number;
  private syncInterval?: NodeJS.Timer;

  constructor(
    private onSync?: (operations: SyncOperation[]) => Promise<void>,
    private onError?: (error: Error, operation: SyncOperation) => void
  ) {}

  /**
   * Queue a local change for sync
   */
  queueOperation(operation: Omit<SyncOperation, 'id' | 'timestamp' | 'synced' | 'attempts'>): string {
    const id = `${operation.entity}:${operation.entityId}:${Date.now()}`;

    const op: SyncOperation = {
      ...operation,
      id,
      timestamp: Date.now(),
      synced: false,
      attempts: 0,
    };

    this.operations.set(id, op);
    return id;
  }

  /**
   * Get all pending operations
   */
  getPendingOperations(): SyncOperation[] {
    return Array.from(this.operations.values()).filter(op => !op.synced);
  }

  /**
   * Get current sync status
   */
  getStatus(): SyncStatus {
    const pendingOps = this.getPendingOperations();
    const failedOps = pendingOps.filter(op => op.error);

    return {
      isSyncing: this.isSyncing,
      lastSyncAt: this.lastSyncAt,
      pendingChanges: pendingOps.length,
      failedOperations: failedOps.length,
    };
  }

  /**
   * Sync all pending operations
   */
  async sync(): Promise<void> {
    if (this.isSyncing) return;

    this.isSyncing = true;
    const pending = this.getPendingOperations();

    if (pending.length === 0) {
      this.isSyncing = false;
      return;
    }

    try {
      if (this.onSync) {
        await this.onSync(pending);
      }

      // Mark operations as synced
      for (const op of pending) {
        const stored = this.operations.get(op.id);
        if (stored) {
          stored.synced = true;
          stored.attempts++;
        }
      }

      this.lastSyncAt = Date.now();
    } catch (error) {
      // Handle sync errors
      for (const op of pending) {
        const stored = this.operations.get(op.id);
        if (stored) {
          stored.attempts++;
          stored.lastAttemptAt = Date.now();
          stored.error = error instanceof Error ? error.message : String(error);

          if (this.onError) {
            this.onError(error instanceof Error ? error : new Error(String(error)), op);
          }
        }
      }
    } finally {
      this.isSyncing = false;
    }
  }

  /**
   * Start automatic sync at regular intervals
   */
  startAutoSync(intervalMs: number = 30000): void {
    this.syncInterval = setInterval(() => this.sync(), intervalMs);
  }

  /**
   * Stop automatic sync
   */
  stopAutoSync(): void {
    if (this.syncInterval) {
      clearInterval(this.syncInterval);
      this.syncInterval = undefined;
    }
  }

  /**
   * Clear a specific operation from the queue
   */
  clearOperation(id: string): void {
    this.operations.delete(id);
  }

  /**
   * Clear all operations from the queue
   */
  clearAllOperations(): void {
    this.operations.clear();
  }

  /**
   * Clear all synced operations
   */
  clearSyncedOperations(): void {
    for (const [id, op] of this.operations.entries()) {
      if (op.synced) {
        this.operations.delete(id);
      }
    }
  }
}

// Export singleton instance
export const syncEngine = new SyncEngine();
