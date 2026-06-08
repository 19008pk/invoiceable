<?php

namespace Tests\Feature;

use App\Enums\TenantStatus;
use App\Models\Tenant;
use App\Models\TenantDatabaseConnection;
use App\Services\Tenancy\TenantProvisioner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class TenantResolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenant_current_requires_resolved_tenant(): void
    {
        $this->getJson('/api/v1/tenant/current')
            ->assertNotFound()
            ->assertJsonPath('errors.0.code', 'TENANT_NOT_RESOLVED');
    }

    public function test_tenant_current_uses_resolved_tenant_database(): void
    {
        $tenant = Tenant::factory()->create([
            'name' => 'Acme Services',
            'slug' => 'acme-services',
            'status' => TenantStatus::Provisioning,
        ]);

        $databasePath = database_path('testing/tenant-acme.sqlite');
        File::delete($databasePath);

        TenantDatabaseConnection::query()->create([
            'tenant_id' => $tenant->id,
            'driver' => 'sqlite',
            'database' => $databasePath,
        ]);

        app(TenantProvisioner::class)->provision($tenant);

        $this->getJson('/api/v1/tenant/current', ['X-Tenant-ID' => (string) $tenant->id])
            ->assertOk()
            ->assertJsonPath('data.tenant.slug', 'acme-services')
            ->assertJsonPath('data.settings.business_name', 'Acme Services');
    }
}
