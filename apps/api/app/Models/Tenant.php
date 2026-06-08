<?php

namespace App\Models;

use App\Enums\TenantStatus;
use Database\Factories\TenantFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['name', 'slug', 'status', 'provisioned_at', 'failed_at', 'failure_reason'])]
class Tenant extends Model
{
    /** @use HasFactory<TenantFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => TenantStatus::class,
            'provisioned_at' => 'immutable_datetime',
            'failed_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    // ==================== Relationships ====================

    public function domains(): HasMany
    {
        return $this->hasMany(TenantDomain::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(TenantUser::class);
    }

    public function databaseConnection(): HasOne
    {
        return $this->hasOne(TenantDatabaseConnection::class);
    }

    public function settings(): HasMany
    {
        return $this->hasMany(TenantSetting::class);
    }

    // ==================== Helper Methods ====================

    /**
     * Get the database name for this tenant
     */
    public function databaseName(): string
    {
        return 'tenant_' . $this->id;
    }

    /**
     * Check if tenant is provisioned and active
     */
    public function isProvisioned(): bool
    {
        return $this->status?->value === TenantStatus::ACTIVE->value && $this->provisioned_at !== null;
    }

    /**
     * Check if tenant is still being provisioned
     */
    public function isProvisioning(): bool
    {
        return $this->status?->value === TenantStatus::PROVISIONING->value;
    }

    /**
     * Check if tenant provisioning failed
     */
    public function hasFailedProvisioning(): bool
    {
        return $this->status?->value === TenantStatus::FAILED->value;
    }

    /**
     * Check if tenant can be deleted
     */
    public function canBeDeleted(): bool
    {
        return $this->status !== TenantStatus::ACTIVE;
    }

    /**
     * Get the primary domain for this tenant
     */
    public function primaryDomain(): ?TenantDomain
    {
        return $this->domains()->where('is_primary', true)->first();
    }

    /**
     * Get owner of the tenant (first user with owner role)
     */
    public function owner(): ?User
    {
        $ownerRelation = $this->users()
            ->where('role', \App\Enums\TenantUserRole::OWNER->value)
            ->first();

        return $ownerRelation?->user;
    }

    /**
     * Get active tenant users
     */
    public function activeUsers()
    {
        return $this->users()->where('is_active', true);
    }

    /**
     * Get a setting value for this tenant
     */
    public function getSetting(string $key, mixed $default = null): mixed
    {
        $setting = $this->settings()->where('key', $key)->first();
        return $setting?->value ?? $default;
    }

    /**
     * Set a setting value for this tenant
     */
    public function setSetting(string $key, mixed $value): void
    {
        $this->settings()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
    }

    // ==================== Scopes ====================

    /**
     * Scope to get active tenants only
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', TenantStatus::ACTIVE);
    }

    /**
     * Scope to get inactive tenants
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('status', '!=', TenantStatus::ACTIVE);
    }

    /**
     * Scope to get provisioning tenants
     */
    public function scopeProvisioning(Builder $query): Builder
    {
        return $query->where('status', TenantStatus::PROVISIONING);
    }

    /**
     * Scope to get failed tenants
     */
    public function scopeFailed(Builder $query): Builder
    {
        return $query->where('status', TenantStatus::FAILED);
    }

    /**
     * Scope by slug
     */
    public function scopeBySlug(Builder $query, string $slug): Builder
    {
        return $query->where('slug', $slug);
    }

    /**
     * Scope by name (case-insensitive)
     */
    public function scopeByName(Builder $query, string $name): Builder
    {
        return $query->where('name', 'LIKE', '%' . $name . '%');
    }

    // ==================== Lifecycle Hooks ====================

    /**
     * Mark tenant as provisioned
     */
    public function markAsProvisioned(): void
    {
        $this->update([
            'status' => TenantStatus::ACTIVE,
            'provisioned_at' => now(),
            'failed_at' => null,
            'failure_reason' => null,
        ]);
    }

    /**
     * Mark tenant provisioning as failed
     */
    public function markProvisioningAsFailed(string $reason): void
    {
        $this->update([
            'status' => TenantStatus::FAILED,
            'failed_at' => now(),
            'failure_reason' => $reason,
        ]);
    }

    /**
     * Start provisioning
     */
    public function startProvisioning(): void
    {
        $this->update(['status' => TenantStatus::PROVISIONING]);
    }
}
