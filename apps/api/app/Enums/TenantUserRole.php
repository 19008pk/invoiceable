<?php

namespace App\Enums;

enum TenantUserRole: string
{
    case OWNER = 'owner';
    case ADMIN = 'admin';
    case MEMBER = 'member';

    // Future roles for later phases
    // case Manager = 'manager';
    // case Staff = 'staff';
    // case Accountant = 'accountant';
    // case Auditor = 'auditor';

    public function label(): string
    {
        return match ($this) {
            self::OWNER => 'Owner',
            self::ADMIN => 'Administrator',
            self::MEMBER => 'Member',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::OWNER => 'Full access to all features and settings',
            self::ADMIN => 'Access to most features and user management',
            self::MEMBER => 'Limited access to view and create data',
        };
    }
}
