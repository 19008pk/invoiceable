<?php

namespace App\Services\Tenancy;

use App\Enums\TenantStatus;
use App\Models\Tenant;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Throwable;

class TenantProvisioner
{
    public function __construct(private readonly TenantManager $tenancy) {}

    public function provision(Tenant $tenant): Tenant
    {
        try {
            $tenant->update([
                'status' => TenantStatus::PROVISIONING->value,
                'failed_at' => null,
                'failure_reason' => null,
            ]);

            $connection = $tenant->databaseConnection;

            if (! $connection) {
                throw new TenantResolutionException('Tenant database connection is not configured.');
            }

            if ($connection->driver === 'sqlite') {
                $this->ensureSqliteDatabaseExists($connection->database);
            }

            $this->tenancy->initialize($tenant->fresh('databaseConnection'));

            Artisan::call('migrate', [
                '--database' => 'tenant',
                '--path' => 'database/migrations/tenant',
                '--force' => true,
            ]);

            DB::connection('tenant')->table('tenant_settings')->updateOrInsert(
                ['id' => 1],
                [
                    'business_name' => $tenant->name,
                    'currency' => 'USD',
                    'timezone' => 'UTC',
                    'invoice_prefix' => 'INV',
                    'next_invoice_number' => 1,
                    'tax_rate' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );

            $connection->update([
                'last_migrated_at' => now(),
                'migration_version' => now()->toIso8601String(),
            ]);

            $tenant->update([
                'status' => TenantStatus::ACTIVE->value,
                'provisioned_at' => now(),
            ]);
        } catch (Throwable $throwable) {
            $tenant->update([
                'status' => TenantStatus::FAILED->value,
                'failed_at' => now(),
                'failure_reason' => $throwable->getMessage(),
            ]);

            throw $throwable;
        } finally {
            $this->tenancy->forget();
        }

        return $tenant->fresh(['databaseConnection', 'domains']);
    }

    private function ensureSqliteDatabaseExists(string $path): void
    {
        $resolvedPath = str_starts_with($path, DIRECTORY_SEPARATOR)
            ? $path
            : base_path($path);

        File::ensureDirectoryExists(dirname($resolvedPath));

        if (! File::exists($resolvedPath)) {
            File::put($resolvedPath, '');
        }
    }
}
