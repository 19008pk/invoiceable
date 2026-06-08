<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\TenantSetting;
use App\Services\Tenancy\TenantManager;
use Illuminate\Http\JsonResponse;

class TenantCurrentController extends Controller
{
    public function __invoke(TenantManager $tenancy): JsonResponse
    {
        $tenant = $tenancy->current();
        $settings = TenantSetting::query()->first();

        return response()->json([
            'data' => [
                'tenant' => [
                    'id' => $tenant?->id,
                    'name' => $tenant?->name,
                    'slug' => $tenant?->slug,
                    'status' => $tenant?->status->value,
                ],
                'settings' => $settings ? [
                    'business_name' => $settings->business_name,
                    'currency' => $settings->currency,
                    'timezone' => $settings->timezone,
                    'invoice_prefix' => $settings->invoice_prefix,
                    'next_invoice_number' => $settings->next_invoice_number,
                ] : null,
            ],
            'meta' => [],
            'errors' => [],
        ]);
    }
}
