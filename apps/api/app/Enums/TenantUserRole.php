<?php

namespace App\Enums;

enum TenantUserRole: string
{
    case Owner = 'owner';
    case Admin = 'admin';
    case Manager = 'manager';
    case Staff = 'staff';
    case Accountant = 'accountant';
    case Auditor = 'auditor';
}
