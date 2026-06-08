<?php

namespace Tests\Unit\Models;

use App\Enums\TenantStatus;
use App\Enums\TenantUserRole;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test tenant can be created with required fields
     */
    public function test_tenant_can_be_created(): void
    {
        $tenant = Tenant::factory()->create([
            'name' => 'Acme Inc',
            'slug' => 'acme',
        ]);

        $this->assertDatabaseHas('tenants', [
            'id' => $tenant->id,
            'name' => 'Acme Inc',
            'slug' => 'acme',
        ]);
    }

    /**
     * Test database name generation
     */
    public function test_database_name_generation(): void
    {
        $tenant = Tenant::factory()->create();

        $this->assertEquals('tenant_' . $tenant->id, $tenant->databaseName());
    }

    /**
     * Test isProvisioned helper method
     */
    public function test_is_provisioned_returns_true_when_active_and_provisioned_at_set(): void
    {
        $tenant = Tenant::factory()->create([
            'status' => TenantStatus::ACTIVE,
            'provisioned_at' => now(),
        ]);

        $this->assertTrue($tenant->isProvisioned());
    }

    /**
     * Test isProvisioned returns false when not active
     */
    public function test_is_provisioned_returns_false_when_not_active(): void
    {
        $tenant = Tenant::factory()->create([
            'status' => TenantStatus::PROVISIONING,
            'provisioned_at' => now(),
        ]);

        $this->assertFalse($tenant->isProvisioned());
    }

    /**
     * Test isProvisioning helper method
     */
    public function test_is_provisioning_returns_true_when_provisioning(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::PROVISIONING]);

        $this->assertTrue($tenant->isProvisioning());
    }

    /**
     * Test hasFailedProvisioning helper method
     */
    public function test_has_failed_provisioning_returns_true_when_failed(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::FAILED]);

        $this->assertTrue($tenant->hasFailedProvisioning());
    }

    /**
     * Test canBeDeleted helper method
     */
    public function test_can_be_deleted_returns_false_when_active(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::ACTIVE]);

        $this->assertFalse($tenant->canBeDeleted());
    }

    /**
     * Test canBeDeleted returns true when not active
     */
    public function test_can_be_deleted_returns_true_when_not_active(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::FAILED]);

        $this->assertTrue($tenant->canBeDeleted());
    }

    /**
     * Test markAsProvisioned method
     */
    public function test_mark_as_provisioned(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::PROVISIONING]);

        $tenant->markAsProvisioned();

        $this->assertTrue($tenant->isProvisioned());
        $this->assertEquals(TenantStatus::ACTIVE, $tenant->status);
        $this->assertNotNull($tenant->provisioned_at);
    }

    /**
     * Test markProvisioningAsFailed method
     */
    public function test_mark_provisioning_as_failed(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::PROVISIONING]);

        $tenant->markProvisioningAsFailed('Database connection failed');

        $this->assertTrue($tenant->hasFailedProvisioning());
        $this->assertEquals(TenantStatus::FAILED, $tenant->status);
        $this->assertEquals('Database connection failed', $tenant->failure_reason);
        $this->assertNotNull($tenant->failed_at);
    }

    /**
     * Test startProvisioning method
     */
    public function test_start_provisioning(): void
    {
        $tenant = Tenant::factory()->create(['status' => TenantStatus::PENDING]);

        $tenant->startProvisioning();

        $this->assertTrue($tenant->isProvisioning());
        $this->assertEquals(TenantStatus::PROVISIONING, $tenant->status);
    }

    /**
     * Test active scope
     */
    public function test_active_scope(): void
    {
        Tenant::factory()->count(3)->create(['status' => TenantStatus::ACTIVE]);
        Tenant::factory()->create(['status' => TenantStatus::PROVISIONING]);

        $activeTenants = Tenant::active()->get();

        $this->assertCount(3, $activeTenants);
        $activeTenants->each(fn($t) => $this->assertEquals(TenantStatus::ACTIVE, $t->status));
    }

    /**
     * Test inactive scope
     */
    public function test_inactive_scope(): void
    {
        Tenant::factory()->create(['status' => TenantStatus::ACTIVE]);
        Tenant::factory()->count(2)->create(['status' => TenantStatus::PROVISIONING]);

        $inactiveTenants = Tenant::inactive()->get();

        $this->assertCount(2, $inactiveTenants);
    }

    /**
     * Test bySlug scope
     */
    public function test_by_slug_scope(): void
    {
        Tenant::factory()->create(['slug' => 'acme']);
        Tenant::factory()->create(['slug' => 'widgets']);

        $tenant = Tenant::bySlug('acme')->first();

        $this->assertEquals('acme', $tenant->slug);
    }

    /**
     * Test byName scope
     */
    public function test_by_name_scope(): void
    {
        Tenant::factory()->create(['name' => 'Acme Inc']);
        Tenant::factory()->create(['name' => 'Widget Corp']);

        $tenant = Tenant::byName('Acme')->first();

        $this->assertStringContainsString('Acme', $tenant->name);
    }

    /**
     * Test tenant has many users relationship
     */
    public function test_tenant_has_many_users(): void
    {
        $tenant = Tenant::factory()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user1->id,
        ]);
        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user2->id,
        ]);

        $this->assertCount(2, $tenant->users);
    }

    /**
     * Test getSetting and setSetting methods
     */
    public function test_get_and_set_settings(): void
    {
        $tenant = Tenant::factory()->create();

        $tenant->setSetting('currency', 'USD');
        $tenant->setSetting('timezone', 'UTC');

        $this->assertEquals('USD', $tenant->getSetting('currency'));
        $this->assertEquals('UTC', $tenant->getSetting('timezone'));
    }

    /**
     * Test getSetting returns default when not found
     */
    public function test_get_setting_returns_default(): void
    {
        $tenant = Tenant::factory()->create();

        $value = $tenant->getSetting('non_existent', 'default_value');

        $this->assertEquals('default_value', $value);
    }

    /**
     * Test activeUsers method
     */
    public function test_active_users(): void
    {
        $tenant = Tenant::factory()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user1->id,
            'is_active' => true,
        ]);
        TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user2->id,
            'is_active' => false,
        ]);

        $activeUsers = $tenant->activeUsers()->get();

        $this->assertCount(1, $activeUsers);
    }

    /**
     * Test tenant timestamps are properly cast
     */
    public function test_timestamps_are_cast_to_datetime(): void
    {
        $tenant = Tenant::factory()->create();

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tenant->created_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tenant->updated_at);
    }
}
