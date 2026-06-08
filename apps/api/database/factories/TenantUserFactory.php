<?php

namespace Database\Factories;

use App\Enums\TenantUserRole;
use App\Models\Tenant;
use App\Models\TenantUser;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\TenantUser>
 */
class TenantUserFactory extends Factory
{
    protected $model = TenantUser::class;

    protected $connection = 'tenant';

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'tenant_id' => Tenant::factory(),
            'user_id' => User::factory(),
            'role' => TenantUserRole::MEMBER->value,
            'is_active' => true,
            'invited_at' => now(),
            'joined_at' => now(),
        ];
    }

    /**
     * Mark user as owner
     */
    public function owner(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => TenantUserRole::OWNER->value,
        ]);
    }

    /**
     * Mark user as admin
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => TenantUserRole::ADMIN->value,
        ]);
    }

    /**
     * Mark user as member
     */
    public function member(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => TenantUserRole::MEMBER->value,
        ]);
    }

    /**
     * Mark user as inactive
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_active' => false,
        ]);
    }

    /**
     * Mark user as pending (invited but not joined)
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'joined_at' => null,
        ]);
    }

    /**
     * Set specific tenant
     */
    public function forTenant(Tenant $tenant): static
    {
        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenant->id,
        ]);
    }

    /**
     * Set specific user
     */
    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
        ]);
    }
}
