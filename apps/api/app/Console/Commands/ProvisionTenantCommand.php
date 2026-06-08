<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Tenancy\TenantProvisioner;
use Illuminate\Console\Command;

class ProvisionTenantCommand extends Command
{
    protected $signature = 'tenant:provision {tenant : Tenant ID or slug}';

    protected $description = 'Provision or reprovision a tenant database and run tenant migrations.';

    public function handle(TenantProvisioner $provisioner): int
    {
        $identifier = $this->argument('tenant');

        $tenant = Tenant::query()
            ->with('databaseConnection')
            ->where('id', $identifier)
            ->orWhere('slug', $identifier)
            ->first();

        if (! $tenant) {
            $this->error('Tenant not found.');

            return self::FAILURE;
        }

        $provisioner->provision($tenant);

        $this->info("Tenant [{$tenant->slug}] provisioned.");

        return self::SUCCESS;
    }
}
