<?php

namespace App\Services\Tenancy;

use App\Models\Tenant;
use App\Models\TenantDatabaseConnection;
use Illuminate\Database\ConnectionResolverInterface;
use Illuminate\Support\Facades\DB;
use PDO;
use PDOException;

class TenantDatabaseManager
{
    protected ConnectionResolverInterface $resolver;

    public function __construct(ConnectionResolverInterface $resolver)
    {
        $this->resolver = $resolver;
    }

    /**
     * Create a new database for a tenant
     */
    public function createDatabase(Tenant $tenant): void
    {
        try {
            $databaseName = $tenant->databaseName();

            // Get the default MySQL connection
            $connection = DB::connection('mysql');

            // Create the database
            $connection->statement("CREATE DATABASE IF NOT EXISTS `{$databaseName}`");

            // Store the database connection info
            TenantDatabaseConnection::updateOrCreate(
                ['tenant_id' => $tenant->id],
                [
                    'driver' => 'mysql',
                    'host' => config('database.connections.mysql.host'),
                    'port' => config('database.connections.mysql.port'),
                    'database' => $databaseName,
                    'username' => config('database.connections.mysql.username'),
                    'password' => config('database.connections.mysql.password'),
                ]
            );
        } catch (PDOException $e) {
            throw new TenantResolutionException(
                "Failed to create database for tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Delete a tenant's database
     */
    public function deleteDatabase(Tenant $tenant): void
    {
        try {
            $databaseName = $tenant->databaseName();
            $connection = DB::connection('mysql');

            // Drop the database
            $connection->statement("DROP DATABASE IF EXISTS `{$databaseName}`");

            // Remove database connection record
            $tenant->databaseConnection()->delete();
        } catch (PDOException $e) {
            throw new TenantResolutionException(
                "Failed to delete database for tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Check if tenant database exists
     */
    public function databaseExists(Tenant $tenant): bool
    {
        try {
            $databaseName = $tenant->databaseName();
            $connection = DB::connection('mysql');

            $result = $connection->selectOne(
                "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME = ?",
                [$databaseName]
            );

            return $result !== null;
        } catch (PDOException $e) {
            return false;
        }
    }

    /**
     * Get the configuration for a tenant's database connection
     */
    public function getConnectionConfig(Tenant $tenant): array
    {
        $dbConnection = $tenant->databaseConnection;

        if (!$dbConnection) {
            throw new TenantResolutionException(
                "No database connection found for tenant {$tenant->id}"
            );
        }

        return [
            'driver' => $dbConnection->driver ?? 'mysql',
            'host' => $dbConnection->host ?? config('database.connections.mysql.host'),
            'port' => $dbConnection->port ?? config('database.connections.mysql.port'),
            'database' => $dbConnection->database,
            'username' => $dbConnection->username ?? config('database.connections.mysql.username'),
            'password' => $dbConnection->password ?? config('database.connections.mysql.password'),
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'engine' => null,
        ];
    }

    /**
     * Switch to a tenant's database connection
     */
    public function switchToTenant(Tenant $tenant): void
    {
        try {
            $config = $this->getConnectionConfig($tenant);

            // Update the 'tenant' connection configuration
            config(['database.connections.tenant' => $config]);

            // Force reconnection
            $this->resolver->purge('tenant');

            // Test the connection
            $this->testConnection('tenant');
        } catch (\Exception $e) {
            throw new TenantResolutionException(
                "Failed to switch to tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Test a database connection
     */
    public function testConnection(string $connectionName): bool
    {
        try {
            DB::connection($connectionName)->selectOne('SELECT 1');
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Get database statistics for a tenant
     */
    public function getDatabaseStats(Tenant $tenant): array
    {
        try {
            $this->switchToTenant($tenant);

            $connection = DB::connection('tenant');

            // Get database size
            $sizeResult = $connection->selectOne(
                "SELECT ROUND((data_length + index_length) / 1024 / 1024, 2) AS size_mb
                 FROM INFORMATION_SCHEMA.TABLES
                 WHERE table_schema = DATABASE()"
            );

            // Get table count
            $tableCount = $connection->select(
                "SELECT COUNT(*) as count FROM INFORMATION_SCHEMA.TABLES WHERE table_schema = DATABASE()"
            )[0]->count;

            return [
                'database_name' => $tenant->databaseName(),
                'size_mb' => $sizeResult->size_mb ?? 0,
                'table_count' => $tableCount,
                'last_health_check_at' => $tenant->databaseConnection->last_health_check_at,
            ];
        } catch (\Exception $e) {
            throw new TenantResolutionException(
                "Failed to get database stats for tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Backup a tenant's database
     */
    public function backupDatabase(Tenant $tenant, string $backupPath = null): string
    {
        try {
            $databaseName = $tenant->databaseName();
            $backupPath = $backupPath ?? storage_path("backups/{$databaseName}-" . now()->format('Y-m-d-H-i-s') . '.sql');

            // Ensure backup directory exists
            @mkdir(dirname($backupPath), 0755, true);

            // Get database config
            $config = config('database.connections.mysql');

            // Use mysqldump command
            $command = sprintf(
                'mysqldump -h %s -u %s -p"%s" %s > %s',
                escapeshellarg($config['host']),
                escapeshellarg($config['username']),
                escapeshellarg($config['password']),
                escapeshellarg($databaseName),
                escapeshellarg($backupPath)
            );

            $output = null;
            $returnCode = null;
            exec($command, $output, $returnCode);

            if ($returnCode !== 0) {
                throw new \Exception('Backup command failed');
            }

            return $backupPath;
        } catch (\Exception $e) {
            throw new TenantResolutionException(
                "Failed to backup database for tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Record a health check for the tenant database
     */
    public function recordHealthCheck(Tenant $tenant, bool $healthy = true): void
    {
        $dbConnection = $tenant->databaseConnection;

        if ($dbConnection) {
            $dbConnection->update([
                'last_health_check_at' => now(),
            ]);
        }
    }

    /**
     * Verify a tenant database is healthy
     */
    public function verifyDatabaseHealth(Tenant $tenant): bool
    {
        try {
            $this->switchToTenant($tenant);
            $isHealthy = $this->testConnection('tenant');
            $this->recordHealthCheck($tenant, $isHealthy);
            return $isHealthy;
        } catch (\Exception $e) {
            $this->recordHealthCheck($tenant, false);
            return false;
        }
    }

    /**
     * Get all tenant databases and their sizes
     */
    public function getAllTenantDatabases(): array
    {
        try {
            $connection = DB::connection('mysql');

            $databases = $connection->select(
                "SELECT table_schema as database_name,
                        ROUND((SUM(data_length + index_length) / 1024 / 1024), 2) as size_mb
                 FROM information_schema.tables
                 WHERE table_schema LIKE 'tenant_%'
                 GROUP BY table_schema
                 ORDER BY table_schema"
            );

            return $databases;
        } catch (\Exception $e) {
            throw new TenantResolutionException("Failed to get tenant databases: " . $e->getMessage());
        }
    }

    /**
     * Optimize a tenant's database
     */
    public function optimizeDatabase(Tenant $tenant): void
    {
        try {
            $this->switchToTenant($tenant);
            $connection = DB::connection('tenant');

            // Get all tables
            $tables = $connection->select("SHOW TABLES");

            // Optimize each table
            foreach ($tables as $table) {
                $tableName = (array)$table;
                $tableName = array_values($tableName)[0];
                $connection->statement("OPTIMIZE TABLE `{$tableName}`");
            }

            $tenant->databaseConnection->update([
                'last_migrated_at' => now(),
            ]);
        } catch (\Exception $e) {
            throw new TenantResolutionException(
                "Failed to optimize database for tenant {$tenant->id}: " . $e->getMessage()
            );
        }
    }

    /**
     * Reset a tenant's database (delete and recreate)
     */
    public function resetDatabase(Tenant $tenant): void
    {
        $this->deleteDatabase($tenant);
        $this->createDatabase($tenant);
    }
}
