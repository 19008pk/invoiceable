import { useEffect, useState } from 'react';
import './App.css';

interface SyncStatus {
  isSyncing: boolean;
  lastSync: string | null;
  pendingChanges: number;
}

export default function App() {
  const [syncStatus, setSyncStatus] = useState<SyncStatus>({
    isSyncing: false,
    lastSync: null,
    pendingChanges: 0,
  });

  useEffect(() => {
    checkSyncStatus();
    const interval = setInterval(checkSyncStatus, 30000);
    return () => clearInterval(interval);
  }, []);

  async function checkSyncStatus() {
    try {
      // Check sync status from local store
      const status = await (window as any).api.sync.getStatus();
      setSyncStatus(status);
    } catch (error) {
      console.error('Failed to check sync status:', error);
    }
  }

  async function handleSync() {
    setSyncStatus((prev) => ({ ...prev, isSyncing: true }));
    try {
      await (window as any).api.sync.pushChanges({});
      await (window as any).api.sync.pullChanges();
      checkSyncStatus();
    } catch (error) {
      console.error('Sync failed:', error);
    } finally {
      setSyncStatus((prev) => ({ ...prev, isSyncing: false }));
    }
  }

  return (
    <div className="min-h-screen bg-gray-50">
      <nav className="bg-white border-b">
        <div className="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
          <h1 className="text-2xl font-bold">Invoiceable</h1>
          <div className="space-x-4">
            <span className="text-sm text-gray-600">
              {syncStatus.isSyncing ? '🔄 Syncing...' : '✓ Synced'}
            </span>
            <button
              onClick={handleSync}
              disabled={syncStatus.isSyncing}
              className="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 disabled:opacity-50"
            >
              {syncStatus.isSyncing ? 'Syncing...' : 'Sync Now'}
            </button>
          </div>
        </div>
      </nav>

      <main className="max-w-7xl mx-auto p-8">
        <div className="grid grid-cols-3 gap-4">
          <div className="bg-white rounded-lg shadow p-6">
            <p className="text-gray-600">Last Sync</p>
            <p className="text-xl font-semibold">
              {syncStatus.lastSync
                ? new Date(syncStatus.lastSync).toLocaleString()
                : 'Never'}
            </p>
          </div>
          <div className="bg-white rounded-lg shadow p-6">
            <p className="text-gray-600">Pending Changes</p>
            <p className="text-3xl font-bold">{syncStatus.pendingChanges}</p>
          </div>
          <div className="bg-white rounded-lg shadow p-6">
            <p className="text-gray-600">Sync Status</p>
            <p className="text-xl font-semibold">
              {syncStatus.isSyncing ? 'In Progress' : 'Idle'}
            </p>
          </div>
        </div>

        <section className="mt-8">
          <h2 className="text-2xl font-bold mb-4">Welcome to Invoiceable Desktop</h2>
          <p className="text-gray-700 mb-4">
            This is your local desktop application with offline-first capabilities.
            Your invoices, customers, and financial data sync automatically whenever
            you're online.
          </p>
          <div className="bg-blue-50 border border-blue-200 rounded-lg p-4">
            <p className="text-sm text-blue-800">
              💡 <strong>Tip:</strong> You can work offline and your changes will sync
              when you reconnect to the internet.
            </p>
          </div>
        </section>
      </main>
    </div>
  );
}
