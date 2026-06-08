<?php

namespace App\Enums;

enum TenantStatus: string
{
    case PENDING = 'pending';
    case PROVISIONING = 'provisioning';
    case ACTIVE = 'active';
    case SUSPENDED = 'suspended';
    case FAILED = 'failed';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'Pending',
            self::PROVISIONING => 'Provisioning',
            self::ACTIVE => 'Active',
            self::SUSPENDED => 'Suspended',
            self::FAILED => 'Failed',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::PENDING => 'Waiting to be provisioned',
            self::PROVISIONING => 'Database and settings are being set up',
            self::ACTIVE => 'Tenant is active and ready to use',
            self::SUSPENDED => 'Tenant has been suspended',
            self::FAILED => 'Provisioning failed',
        };
    }
}
