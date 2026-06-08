<?php

namespace App\Console\Commands;

use App\Models\Tenant;
use App\Services\Tenancy\TenantProvisioner;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class CreateTenantCommand extends Command
{
    protected $signature = 'tenant:create
        {name : Tenant business name}
        {--slug= : Tenant slug}
        {--domain= : Optional tenant domain}
        {--database= : Tenant database name or SQLite path}
        {--driver=sqlite : Tenant database driver}';

    protected $description = 'Create a tenant, configure its database connection, and provision its database.';

    public function handle(TenantProvisioner $provisioner): int
    {
        $name = (string) $this->argument('name');
        $slug = (string) ($this->option('slug') ?: Str::slug($name));
        $driver = (string) $this->option('driver');
        $database = (string) ($this->option('database') ?: "database/tenants/{$slug}.sqlite");

        if (Tenant::query()->where('slug', $slug)->exists()) {
            $this->error("Tenant slug [{$slug}] already exists.");

            return self::FAILURE;
        }

        $tenant = Tenant::query()->create([
            'name' => $name,
            'slug' => $slug,
        ]);

        $tenant->databaseConnection()->create([
            'driver' => $driver,
            'database' => $database,
        ]);

        if ($domain = $this->option('domain')) {
            $tenant->domains()->create([
                'domain' => (string) $domain,
                'is_primary' => true,
                'verified_at' => now(),
            ]);
        }

        $tenant = $provisioner->provision($tenant->fresh('databaseConnection'));

        $this->info("Tenant [{$tenant->slug}] created and provisioned.");
        $this->line("Tenant ID: {$tenant->id}");
        $this->line("Database: {$tenant->databaseConnection->database}");

        return self::SUCCESS;
    }
}
