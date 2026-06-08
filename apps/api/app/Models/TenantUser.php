<?php

namespace App\Models;

use App\Enums\TenantUserRole;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'user_id', 'role', 'is_active', 'invited_at', 'joined_at'])]
class TenantUser extends Model
{
    protected function casts(): array
    {
        return [
            'role' => TenantUserRole::class,
            'is_active' => 'boolean',
            'invited_at' => 'immutable_datetime',
            'joined_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
