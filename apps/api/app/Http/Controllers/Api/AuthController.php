<?php

namespace App\Http\Controllers\Api;

use App\Enums\TenantStatus;
use App\Enums\TenantUserRole;
use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\TenantDatabaseConnection;
use App\Models\TenantUser;
use App\Models\User;
use App\Services\Tenancy\TenantProvisioner;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private TenantProvisioner $tenantProvisioner) {}

    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'organization_name' => 'required|string|max:255',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'api_token' => Str::random(80),
        ]);

        $tenant = Tenant::create([
            'name' => $validated['organization_name'],
            'slug' => Str::slug($validated['organization_name']) . '-' . $user->id,
            'status' => TenantStatus::PROVISIONING->value,
        ]);

        TenantDatabaseConnection::create([
            'tenant_id' => $tenant->id,
            'driver' => 'sqlite',
            'database' => "database/tenants/{$tenant->slug}.sqlite",
        ]);

        TenantUser::create([
            'tenant_id' => $tenant->id,
            'user_id' => $user->id,
            'role' => TenantUserRole::OWNER->value,
            'is_active' => true,
            'joined_at' => now(),
        ]);

        try {
            $this->tenantProvisioner->provision($tenant);
        } catch (\Exception $e) {
            $tenant->update([
                'status' => TenantStatus::FAILED->value,
                'failure_reason' => $e->getMessage(),
                'failed_at' => now(),
            ]);

            return response()->json([
                'message' => 'Tenant provisioning failed',
                'error' => $e->getMessage(),
            ], 500);
        }

        $tenant->update(['status' => TenantStatus::ACTIVE->value, 'provisioned_at' => now()]);

        return response()->json([
            'data' => [
                'user' => $user,
                'tenant' => $tenant,
                'api_token' => $user->api_token,
            ],
            'meta' => [],
            'errors' => [],
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['The provided credentials are invalid.'],
            ]);
        }

        if (!$user->api_token) {
            $user->update(['api_token' => Str::random(80)]);
        }

        $tenants = $user->tenants()->where('tenant_users.is_active', true)->get();

        return response()->json([
            'data' => [
                'user' => $user,
                'tenants' => $tenants,
                'api_token' => $user->api_token,
            ],
            'meta' => [],
            'errors' => [],
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->update(['api_token' => null]);

        return response()->json([
            'data' => null,
            'meta' => [],
            'errors' => [],
        ]);
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user();
        $tenants = $user->tenants()->where('tenant_users.is_active', true)->get();

        return response()->json([
            'data' => [
                'user' => $user,
                'tenants' => $tenants,
                'current_tenant_id' => session('tenant_id'),
            ],
            'meta' => [],
            'errors' => [],
        ]);
    }
}
