<?php

namespace Tests\Unit\Models;

use App\Enums\TenantUserRole;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TenantUserTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test tenant user can be created
     */
    public function test_tenant_user_can_be_created(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->create();

        $tenantUser = TenantUser::factory()->create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => TenantUserRole::OWNER,
        ]);

        $this->assertDatabaseHas('tenant_users', [
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => TenantUserRole::OWNER->value,
        ]);
    }

    /**
     * Test isOwner helper method
     */
    public function test_is_owner(): void
    {
        $tenantUser = TenantUser::factory()->create(['role' => TenantUserRole::OWNER]);

        $this->assertTrue($tenantUser->isOwner());
        $this->assertFalse($tenantUser->isAdmin());
        $this->assertFalse($tenantUser->isMember());
    }

    /**
     * Test isAdmin helper method
     */
    public function test_is_admin(): void
    {
        $tenantUser = TenantUser::factory()->create(['role' => TenantUserRole::ADMIN]);

        $this->assertTrue($tenantUser->isAdmin());
        $this->assertFalse($tenantUser->isOwner());
        $this->assertFalse($tenantUser->isMember());
    }

    /**
     * Test isMember helper method
     */
    public function test_is_member(): void
    {
        $tenantUser = TenantUser::factory()->create(['role' => TenantUserRole::MEMBER]);

        $this->assertTrue($tenantUser->isMember());
        $this->assertFalse($tenantUser->isOwner());
        $this->assertFalse($tenantUser->isAdmin());
    }

    /**
     * Test isActive helper method
     */
    public function test_is_active(): void
    {
        $activeTenantUser = TenantUser::factory()->create(['is_active' => true]);
        $inactiveTenantUser = TenantUser::factory()->create(['is_active' => false]);

        $this->assertTrue($activeTenantUser->isActive());
        $this->assertFalse($inactiveTenantUser->isActive());
    }

    /**
     * Test isPending helper method
     */
    public function test_is_pending(): void
    {
        $pendingTenantUser = TenantUser::factory()->create([
            'invited_at' => now(),
            'joined_at' => null,
        ]);

        $joinedTenantUser = TenantUser::factory()->create([
            'invited_at' => now(),
            'joined_at' => now(),
        ]);

        $this->assertTrue($pendingTenantUser->isPending());
        $this->assertFalse($joinedTenantUser->isPending());
    }

    /**
     * Test hasJoined helper method
     */
    public function test_has_joined(): void
    {
        $joinedTenantUser = TenantUser::factory()->create(['joined_at' => now()]);
        $notJoinedTenantUser = TenantUser::factory()->create(['joined_at' => null]);

        $this->assertTrue($joinedTenantUser->hasJoined());
        $this->assertFalse($notJoinedTenantUser->hasJoined());
    }

    /**
     * Test activate method
     */
    public function test_activate(): void
    {
        $tenantUser = TenantUser::factory()->create(['is_active' => false]);

        $tenantUser->activate();

        $this->assertTrue($tenantUser->fresh()->isActive());
    }

    /**
     * Test deactivate method
     */
    public function test_deactivate(): void
    {
        $tenantUser = TenantUser::factory()->create(['is_active' => true]);

        $tenantUser->deactivate();

        $this->assertFalse($tenantUser->fresh()->isActive());
    }

    /**
     * Test markAsJoined method
     */
    public function test_mark_as_joined(): void
    {
        $tenantUser = TenantUser::factory()->create(['joined_at' => null]);

        $tenantUser->markAsJoined();

        $this->assertTrue($tenantUser->fresh()->hasJoined());
        $this->assertNotNull($tenantUser->fresh()->joined_at);
    }

    /**
     * Test active scope
     */
    public function test_active_scope(): void
    {
        TenantUser::factory()->count(2)->create(['is_active' => true]);
        TenantUser::factory()->create(['is_active' => false]);

        $activeUsers = TenantUser::active()->get();

        $this->assertCount(2, $activeUsers);
        $activeUsers->each(fn($u) => $this->assertTrue($u->is_active));
    }

    /**
     * Test inactive scope
     */
    public function test_inactive_scope(): void
    {
        TenantUser::factory()->create(['is_active' => true]);
        TenantUser::factory()->count(2)->create(['is_active' => false]);

        $inactiveUsers = TenantUser::inactive()->get();

        $this->assertCount(2, $inactiveUsers);
    }

    /**
     * Test owners scope
     */
    public function test_owners_scope(): void
    {
        TenantUser::factory()->count(2)->create(['role' => TenantUserRole::OWNER]);
        TenantUser::factory()->create(['role' => TenantUserRole::ADMIN]);

        $owners = TenantUser::owners()->get();

        $this->assertCount(2, $owners);
        $owners->each(fn($u) => $this->assertTrue($u->isOwner()));
    }

    /**
     * Test admins scope
     */
    public function test_admins_scope(): void
    {
        TenantUser::factory()->create(['role' => TenantUserRole::OWNER]);
        TenantUser::factory()->count(2)->create(['role' => TenantUserRole::ADMIN]);

        $admins = TenantUser::admins()->get();

        $this->assertCount(2, $admins);
        $admins->each(fn($u) => $this->assertTrue($u->isAdmin()));
    }

    /**
     * Test members scope
     */
    public function test_members_scope(): void
    {
        TenantUser::factory()->create(['role' => TenantUserRole::OWNER]);
        TenantUser::factory()->count(3)->create(['role' => TenantUserRole::MEMBER]);

        $members = TenantUser::members()->get();

        $this->assertCount(3, $members);
        $members->each(fn($u) => $this->assertTrue($u->isMember()));
    }

    /**
     * Test pending scope
     */
    public function test_pending_scope(): void
    {
        TenantUser::factory()->create([
            'invited_at' => now(),
            'joined_at' => null,
        ]);
        TenantUser::factory()->create([
            'invited_at' => now(),
            'joined_at' => now(),
        ]);

        $pending = TenantUser::pending()->get();

        $this->assertCount(1, $pending);
        $this->assertTrue($pending->first()->isPending());
    }

    /**
     * Test joined scope
     */
    public function test_joined_scope(): void
    {
        TenantUser::factory()->create(['joined_at' => null]);
        TenantUser::factory()->count(2)->create(['joined_at' => now()]);

        $joined = TenantUser::joined()->get();

        $this->assertCount(2, $joined);
        $joined->each(fn($u) => $this->assertTrue($u->hasJoined()));
    }

    /**
     * Test tenant relationship
     */
    public function test_tenant_relationship(): void
    {
        $tenant = Tenant::factory()->create();
        $tenantUser = TenantUser::factory()->create(['tenant_id' => $tenant->id]);

        $this->assertEquals($tenant->id, $tenantUser->tenant->id);
    }

    /**
     * Test user relationship
     */
    public function test_user_relationship(): void
    {
        $user = User::factory()->create();
        $tenantUser = TenantUser::factory()->create(['user_id' => $user->id]);

        $this->assertEquals($user->id, $tenantUser->user->id);
    }

    /**
     * Test role enum casting
     */
    public function test_role_is_cast_to_enum(): void
    {
        $tenantUser = TenantUser::factory()->create(['role' => TenantUserRole::OWNER]);

        $this->assertInstanceOf(TenantUserRole::class, $tenantUser->role);
        $this->assertEquals(TenantUserRole::OWNER, $tenantUser->role);
    }

    /**
     * Test is_active is cast to boolean
     */
    public function test_is_active_is_cast_to_boolean(): void
    {
        $tenantUser = TenantUser::factory()->create(['is_active' => true]);

        $this->assertIsBool($tenantUser->is_active);
        $this->assertTrue($tenantUser->is_active);
    }

    /**
     * Test timestamps are cast to datetime
     */
    public function test_timestamps_are_cast_to_datetime(): void
    {
        $tenantUser = TenantUser::factory()->create();

        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tenantUser->created_at);
        $this->assertInstanceOf(\Illuminate\Support\Carbon::class, $tenantUser->updated_at);
    }
}
