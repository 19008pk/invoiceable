<?php

namespace App\Http\Middleware;

use App\Enums\TenantStatus;
use App\Models\Tenant;
use App\Services\Tenancy\TenantManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveTenant
{
    public function __construct(private readonly TenantManager $tenancy) {}

    public function handle(Request $request, Closure $next): Response
    {
        $tenant = $this->resolve($request);

        if (! $tenant instanceof Tenant) {
            return response()->json([
                'data' => null,
                'meta' => [],
                'errors' => [[
                    'code' => 'TENANT_NOT_RESOLVED',
                    'message' => 'The request does not map to a valid tenant.',
                ]],
            ], 404);
        }

        if ($tenant->status !== TenantStatus::Active) {
            return response()->json([
                'data' => null,
                'meta' => ['tenant' => ['id' => $tenant->id, 'status' => $tenant->status->value]],
                'errors' => [[
                    'code' => 'TENANT_INACTIVE',
                    'message' => 'The tenant is not active.',
                ]],
            ], 423);
        }

        $this->tenancy->initialize($tenant);

        try {
            return $next($request);
        } finally {
            $this->tenancy->forget();
        }
    }

    private function resolve(Request $request): ?Tenant
    {
        $tenantId = $request->header('X-Tenant-ID');

        if ($tenantId) {
            return Tenant::query()
                ->with('databaseConnection')
                ->whereKey($tenantId)
                ->first();
        }

        $host = $request->getHost();

        return Tenant::query()
            ->with('databaseConnection')
            ->whereHas('domains', fn ($query) => $query->where('domain', $host))
            ->first();
    }
}
