<?php

namespace App\Models;

use App\Enums\TenantUserRole;
use Database\Factories\TenantUserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'role', 'is_active', 'invited_at', 'joined_at'])]
class TenantUser extends Model
{
    /** @use HasFactory<TenantUserFactory> */
    use HasFactory;

    protected $connection = 'tenant';

    protected function casts(): array
    {
        return [
            'role' => TenantUserRole::class,
            'is_active' => 'boolean',
            'invited_at' => 'immutable_datetime',
            'joined_at' => 'immutable_datetime',
            'created_at' => 'immutable_datetime',
            'updated_at' => 'immutable_datetime',
        ];
    }

    // ==================== Relationships ====================

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ==================== Helper Methods ====================

    /**
     * Check if user is owner
     */
    public function isOwner(): bool
    {
        return $this->role?->value === TenantUserRole::OWNER->value;
    }

    /**
     * Check if user is admin
     */
    public function isAdmin(): bool
    {
        return $this->role?->value === TenantUserRole::ADMIN->value;
    }

    /**
     * Check if user is member
     */
    public function isMember(): bool
    {
        return $this->role?->value === TenantUserRole::MEMBER->value;
    }

    /**
     * Check if user is active
     */
    public function isActive(): bool
    {
        return $this->is_active === true;
    }

    /**
     * Check if user has been invited but not yet joined
     */
    public function isPending(): bool
    {
        return $this->invited_at !== null && $this->joined_at === null;
    }

    /**
     * Check if user has joined the tenant
     */
    public function hasJoined(): bool
    {
        return $this->joined_at !== null;
    }

    /**
     * Activate the user
     */
    public function activate(): void
    {
        $this->update(['is_active' => true]);
    }

    /**
     * Deactivate the user
     */
    public function deactivate(): void
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Mark user as joined
     */
    public function markAsJoined(): void
    {
        $this->update(['joined_at' => now()]);
    }

    // ==================== Scopes ====================

    /**
     * Scope to get active users only
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to get inactive users
     */
    public function scopeInactive(Builder $query): Builder
    {
        return $query->where('is_active', false);
    }

    /**
     * Scope to get owners
     */
    public function scopeOwners(Builder $query): Builder
    {
        return $query->where('role', TenantUserRole::OWNER->value);
    }

    /**
     * Scope to get admins
     */
    public function scopeAdmins(Builder $query): Builder
    {
        return $query->where('role', TenantUserRole::ADMIN->value);
    }

    /**
     * Scope to get members
     */
    public function scopeMembers(Builder $query): Builder
    {
        return $query->where('role', TenantUserRole::MEMBER->value);
    }

    /**
     * Scope to get pending (invited but not joined)
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->whereNotNull('invited_at')->whereNull('joined_at');
    }

    /**
     * Scope to get joined users
     */
    public function scopeJoined(Builder $query): Builder
    {
        return $query->whereNotNull('joined_at');
    }
}
