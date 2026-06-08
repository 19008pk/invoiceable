<?php

namespace App\Services\Tenancy;

use App\Models\Tenant;
use App\Models\TenantDatabaseConnection;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;

class TenantManager
{
    private ?Tenant $tenant = null;

    public function current(): ?Tenant
    {
        return $this->tenant;
    }

    public function initialize(Tenant $tenant): void
    {
        $connection = $tenant->databaseConnection;

        if (! $connection instanceof TenantDatabaseConnection) {
            throw new TenantResolutionException('Tenant database connection is not configured.');
        }

        $this->configureTenantConnection($connection);
        DB::purge('tenant');
        DB::connection('tenant')->reconnect();

        $this->tenant = $tenant;
        app()->instance(Tenant::class, $tenant);
    }

    public function forget(): void
    {
        DB::purge('tenant');
        $this->tenant = null;
        app()->forgetInstance(Tenant::class);
    }

    private function configureTenantConnection(TenantDatabaseConnection $connection): void
    {
        $driver = $connection->driver;

        $config = array_filter([
            'driver' => $driver,
            'database' => $connection->database,
            'host' => $connection->host,
            'port' => $connection->port,
            'username' => $connection->username,
            'password' => $connection->password,
            'charset' => 'utf8mb4',
            'collation' => 'utf8mb4_unicode_ci',
            'prefix' => '',
            'prefix_indexes' => true,
            'strict' => true,
            'foreign_key_constraints' => true,
        ], fn ($value) => $value !== null);

        Config::set('database.connections.tenant', $config);
    }
}
