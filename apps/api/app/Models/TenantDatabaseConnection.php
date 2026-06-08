<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['tenant_id', 'driver', 'database', 'host', 'port', 'username', 'password', 'migration_version', 'last_migrated_at', 'last_health_check_at'])]
class TenantDatabaseConnection extends Model
{
    protected function casts(): array
    {
        return [
            'last_migrated_at' => 'immutable_datetime',
            'last_health_check_at' => 'immutable_datetime',
        ];
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
