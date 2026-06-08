<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['business_name', 'currency', 'timezone', 'invoice_prefix', 'next_invoice_number', 'tax_name', 'tax_rate'])]
class TenantSetting extends TenantModel
{
    protected function casts(): array
    {
        return [
            'next_invoice_number' => 'integer',
            'tax_rate' => 'decimal:4',
        ];
    }
}
