<?php

namespace Database\Factories;

use App\Enums\TenantStatus;
use App\Models\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<Tenant> */
class TenantFactory extends Factory
{
    protected $model = Tenant::class;

    public function definition(): array
    {
        $name = fake()->company();

        return [
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(1000, 9999),
            'status' => TenantStatus::PROVISIONING->value,
        ];
    }

    public function active(): static
    {
        return $this->state(fn () => [
            'status' => TenantStatus::ACTIVE->value,
            'provisioned_at' => now(),
        ]);
    }

    public function failed(): static
    {
        return $this->state(fn () => [
            'status' => TenantStatus::FAILED->value,
            'failed_at' => now(),
            'failure_reason' => 'Test failure',
        ]);
    }

    public function provisioning(): static
    {
        return $this->state(fn () => [
            'status' => TenantStatus::PROVISIONING->value,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'status' => TenantStatus::PENDING->value,
        ]);
    }
}
