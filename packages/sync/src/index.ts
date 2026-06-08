export { SyncEngine, syncEngine } from './SyncEngine';
export type { SyncOperation, SyncStatus } from './SyncEngine';

// Conflict resolution strategies
export enum ConflictResolution {
  LOCAL = 'local',      // Keep local version
  REMOTE = 'remote',    // Keep remote version
  MERGE = 'merge',      // Try to merge
}

export interface ConflictHandler {
  resolve(local: unknown, remote: unknown, field: string): unknown;
}

export class DefaultConflictHandler implements ConflictHandler {
  resolve(_local: unknown, remote: unknown, _field: string): unknown {
    // Default: remote wins
    return remote;
  }
}
