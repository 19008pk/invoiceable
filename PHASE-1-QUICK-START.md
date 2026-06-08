# Phase 1: Quick Start Development Guide

Get started implementing Phase 1 features immediately.

---

## 🎯 What to Build First (Priority Order)

### Priority 1: Core Tenancy (Sprint 1)
The foundation everything depends on.

```bash
# 1. Enhance Tenant model with relationships
# 2. Implement TenantResolver for multi-tenant requests
# 3. Create tenant database connection manager
# 4. Set up migration structure (central vs tenant)
# 5. Implement TenantProvisioner
```

### Priority 2: Authentication (Sprint 2)
Users need to login before anything else works.

```bash
# 1. Create authentication service
# 2. Build login endpoint
# 3. Build refresh token endpoint
# 4. Build logout endpoint
# 5. Add password reset flow
```

### Priority 3: User Management (Sprint 2-3)
Users need to manage team members.

```bash
# 1. Create TenantUser model
# 2. Build user invitation system
# 3. Create user management endpoints
# 4. Add email notifications
```

### Priority 4: Authorization (Sprint 3)
Everything needs permission checks.

```bash
# 1. Define all permissions
# 2. Create Role/Permission models
# 3. Implement RBAC service
# 4. Add CheckPermission middleware
# 5. Protect all endpoints
```

### Priority 5: Audit Logging (Sprint 4)
Track everything for compliance.

```bash
# 1. Create AuditLog model
# 2. Add event listeners
# 3. Log sensitive operations
# 4. Build audit API
```

---

## 📝 Implementation Examples

### 1. Enhance Tenant Model

```php
// app/Models/Tenant.php
class Tenant extends Model
{
    protected $fillable = [
        'name', 'slug', 'status', 'database_name'
    ];

    protected $casts = [
        'status' => TenantStatus::class,
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Relationships
    public function users()
    {
        return $this->belongsToMany(User::class, 'tenant_users')
                    ->withPivot('role')
                    ->withTimestamps();
    }

    public function domains()
    {
        return $this->hasMany(TenantDomain::class);
    }

    public function database()
    {
        return $this->hasOne(TenantDatabaseConnection::class);
    }

    public function settings()
    {
        return $this->hasMany(TenantSetting::class);
    }

    // Helper methods
    public function databaseName(): string
    {
        return 'tenant_' . $this->id;
    }

    public function isProvisioned(): bool
    {
        return $this->status === TenantStatus::ACTIVE;
    }

    public function canBeDeleted(): bool
    {
        return $this->status !== TenantStatus::ACTIVE;
    }
}
```

---

### 2. Authentication Service

```php
// app/Services/Auth/AuthenticationService.php
class AuthenticationService
{
    public function __construct(
        private TokenService $tokenService,
        private AuthorizationService $authService
    ) {}

    public function login(string $email, string $password): array
    {
        $user = User::where('email', $email)->first();

        if (!$user || !Hash::check($password, $user->password)) {
            throw new UnauthorizedException('Invalid credentials');
        }

        if (!$user->is_active) {
            throw new UnauthorizedException('Account is inactive');
        }

        $tokens = $this->tokenService->generateTokens($user);

        event(new UserLoggedIn($user));

        return [
            'access_token' => $tokens['access_token'],
            'refresh_token' => $tokens['refresh_token'],
            'user' => $user->only('id', 'email', 'name')
        ];
    }

    public function logout(User $user): void
    {
        $this->tokenService->revokeToken($user->id);
        event(new UserLoggedOut($user));
    }

    public function refreshToken(string $refreshToken): array
    {
        $user = $this->tokenService->getUserFromRefreshToken($refreshToken);

        if (!$user) {
            throw new UnauthorizedException('Invalid refresh token');
        }

        return $this->tokenService->generateTokens($user);
    }
}
```

---

### 3. User Invitation Service

```php
// app/Services/UserInvitationService.php
class UserInvitationService
{
    public function invite(
        Tenant $tenant,
        string $email,
        string $role,
        User $invitedBy
    ): UserInvitation {
        // Check if user already exists
        $existingUser = User::where('email', $email)->first();
        if ($existingUser && $tenant->users->contains($existingUser)) {
            throw new InvalidArgumentException('User already in tenant');
        }

        // Create invitation
        $invitation = UserInvitation::create([
            'tenant_id' => $tenant->id,
            'email' => $email,
            'role' => $role,
            'token' => Str::random(32),
            'invited_by_id' => $invitedBy->id,
        ]);

        // Send email
        dispatch(
            new SendInvitationEmailJob($invitation)
        );

        event(new UserInvitationSent($invitation));

        return $invitation;
    }

    public function accept(string $token): User
    {
        $invitation = UserInvitation::where('token', $token)
                                    ->whereNull('accepted_at')
                                    ->firstOrFail();

        // Create user if doesn't exist
        $user = User::firstOrCreate(
            ['email' => $invitation->email],
            [
                'name' => $invitation->email,
                'password' => Hash::make(Str::random(32)),
            ]
        );

        // Add to tenant
        $tenant = $invitation->tenant;
        $tenant->users()->attach($user->id, [
            'role' => $invitation->role,
        ]);

        // Mark invitation as accepted
        $invitation->update(['accepted_at' => now()]);

        return $user;
    }
}
```

---

### 4. Authorization Service (RBAC)

```php
// app/Services/AuthorizationService.php
class AuthorizationService
{
    public function hasPermission(User $user, string $permission): bool
    {
        // Get user's roles in current tenant
        $roles = $user->roles()
                     ->where('tenant_id', currentTenantId())
                     ->get();

        // Check if any role has permission
        foreach ($roles as $role) {
            if ($role->permissions()->where('name', $permission)->exists()) {
                return true;
            }
        }

        return false;
    }

    public function authorize(User $user, string $permission): void
    {
        if (!$this->hasPermission($user, $permission)) {
            throw new PermissionDeniedException(
                "User lacks permission: {$permission}"
            );
        }
    }

    public function definePermissions(): array
    {
        return [
            // User management
            'users:create' => 'Create team members',
            'users:read' => 'View team members',
            'users:update' => 'Edit team members',
            'users:delete' => 'Remove team members',

            // Business profile
            'business:read' => 'View business profile',
            'business:edit' => 'Edit business profile',

            // Customers
            'customers:create' => 'Create customers',
            'customers:read' => 'View customers',
            'customers:update' => 'Edit customers',
            'customers:delete' => 'Delete customers',

            // Products
            'products:create' => 'Create products',
            'products:read' => 'View products',
            'products:update' => 'Edit products',
            'products:delete' => 'Delete products',

            // Reports
            'reports:read' => 'View reports',
        ];
    }

    public function seedDefaultRoles(Tenant $tenant): void
    {
        $permissions = $this->definePermissions();
        $permissionIds = Permission::all()->pluck('id');

        // Owner: all permissions
        Role::create(['tenant_id' => $tenant->id, 'name' => 'owner'])
            ->permissions()->attach($permissionIds);

        // Admin: all except user deletion
        $adminPermissions = collect($permissionIds)
            ->reject(fn($id) => /* exclude user:delete */)
            ->toArray();
        Role::create(['tenant_id' => $tenant->id, 'name' => 'admin'])
            ->permissions()->attach($adminPermissions);

        // Member: read-only
        $memberPermissions = collect($permissionIds)
            ->filter(fn($id) => /* include only :read permissions */)
            ->toArray();
        Role::create(['tenant_id' => $tenant->id, 'name' => 'member'])
            ->permissions()->attach($memberPermissions);
    }
}
```

---

### 5. Audit Logging

```php
// app/Services/AuditLogService.php
class AuditLogService
{
    public function log(User $user, string $action, array $data = []): AuditLog
    {
        return AuditLog::create([
            'tenant_id' => currentTenantId(),
            'user_id' => $user->id,
            'action' => $action,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'data' => $data,
            'created_at' => now(),
        ]);
    }

    public function trackSensitiveAction(User $user, string $action): void
    {
        $this->log($user, "SENSITIVE: {$action}");
        
        // Send alert email
        Notification::send($user, new SensitiveActionNotification($action));
    }

    public function getSensitiveActions(): array
    {
        return [
            'user.role_changed',
            'user.deactivated',
            'user.deleted',
            'business_profile.updated',
            'permission.changed',
            'device.revoked',
            'password.reset',
        ];
    }
}

// app/Listeners/LogAuditEvent.php
class LogAuditEvent
{
    public function handle(SensitiveActionPerformed $event)
    {
        app(AuditLogService::class)->trackSensitiveAction(
            $event->user,
            $event->action
        );
    }
}
```

---

## 🛣️ API Routes Structure

```php
// routes/api.php

Route::prefix('v1')->group(function () {
    // Public routes (no auth required)
    Route::post('/auth/login', LoginController::class);
    Route::post('/auth/register', RegisterController::class);
    Route::post('/auth/password-reset', PasswordResetController::class);
    Route::post('/invitations/{token}/accept', 'InvitationController@accept');

    // Protected routes (auth required)
    Route::middleware('auth:sanctum')->group(function () {
        // Auth
        Route::post('/auth/logout', 'Auth\LogoutController@logout');
        Route::post('/auth/refresh', 'Auth\RefreshController@refresh');

        // Profile
        Route::get('/profile', 'ProfileController@show');
        Route::put('/profile', 'ProfileController@update');

        // Tenant-scoped routes
        Route::middleware('tenancy')->group(function () {
            // Dashboard
            Route::get('/dashboard', 'DashboardController@index');

            // Business Profile
            Route::get('/business-profile', 'BusinessProfileController@show');
            Route::put('/business-profile', 'BusinessProfileController@update');

            // Users & Teams
            Route::middleware('permission:users.manage')->group(function () {
                Route::apiResource('users', 'UserController');
                Route::apiResource('invitations', 'InvitationController');
                Route::apiResource('roles', 'RoleController');
                Route::apiResource('permissions', 'PermissionController');
            });

            // Devices
            Route::apiResource('devices', 'DeviceController');
            Route::delete('/devices/{device}', 'DeviceController@destroy');

            // Audit Logs
            Route::middleware('permission:audit.view')->group(function () {
                Route::get('/audit-logs', 'AuditLogController@index');
            });

            // Settings
            Route::get('/settings', 'SettingsController@index');
            Route::put('/settings', 'SettingsController@update');
        });
    });
});
```

---

## 🧪 Testing Examples

```php
// tests/Feature/Auth/LoginTest.php
class LoginTest extends TestCase
{
    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);

        $response = $this->post('/api/v1/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $response->assertOk();
        $response->assertJsonStructure(['access_token', 'refresh_token', 'user']);
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $response = $this->post('/api/v1/auth/login', [
            'email' => 'invalid@example.com',
            'password' => 'wrong',
        ]);

        $response->assertUnauthorized();
    }
}

// tests/Feature/Tenancy/TenantProvisioningTest.php
class TenantProvisioningTest extends TestCase
{
    public function test_tenant_can_be_provisioned()
    {
        $provisioner = app(TenantProvisioner::class);
        $tenant = $provisioner->provision([
            'name' => 'Acme Inc',
            'slug' => 'acme',
        ]);

        $this->assertDatabaseHas('tenants', [
            'slug' => 'acme',
            'status' => TenantStatus::ACTIVE,
        ]);

        // Verify database was created
        $this->assertTrue(Schema::connection('tenant_' . $tenant->id)->hasTable('users'));
    }
}

// tests/Feature/Authorization/RoleBasedAccessTest.php
class RoleBasedAccessTest extends TestCase
{
    public function test_only_users_with_permission_can_access_endpoint()
    {
        $owner = User::factory()
                    ->create()
                    ->assignRole($this->tenant, 'owner');
        
        $member = User::factory()
                     ->create()
                     ->assignRole($this->tenant, 'member');

        // Owner can access
        $this->actingAs($owner)
             ->get('/api/v1/users')
             ->assertOk();

        // Member cannot access
        $this->actingAs($member)
             ->get('/api/v1/users')
             ->assertForbidden();
    }
}
```

---

## 📋 Database Migrations Checklist

### Central Database Migrations
```php
// database/migrations/central/create_tenants_table
// database/migrations/central/create_tenant_domains_table
// database/migrations/central/create_users_table
// database/migrations/central/create_audit_logs_table
```

### Tenant Database Migrations
```php
// database/migrations/tenant/create_tenant_users_table
// database/migrations/tenant/create_roles_table
// database/migrations/tenant/create_permissions_table
// database/migrations/tenant/create_user_roles_table
// database/migrations/tenant/create_user_invitations_table
// database/migrations/tenant/create_devices_table
// database/migrations/tenant/create_business_profiles_table
// database/migrations/tenant/create_tenant_settings_table
// database/migrations/tenant/create_audit_logs_table
```

---

## 🚀 Development Commands

```bash
# Create new migration (central)
docker-compose exec -T app php artisan make:migration create_table_name

# Create new migration (tenant)
docker-compose exec -T app php artisan make:migration create_table_name --path=database/migrations/tenant

# Create model
docker-compose exec -T app php artisan make:model ModelName

# Create controller
docker-compose exec -T app php artisan make:controller Api/ControllerName

# Create service
docker-compose exec -T app php artisan make:class Services/ServiceName

# Create test
docker-compose exec -T app php artisan make:test Feature/FeatureTest

# Run migrations
docker-compose exec -T app php artisan migrate

# Run specific seeder
docker-compose exec -T app php artisan db:seed --class=CentralDatabaseSeeder

# Run tests
docker-compose exec -T app php artisan test

# Run tests with coverage
docker-compose exec -T app php artisan test --coverage
```

---

## ✅ Daily Development Checklist

Each day, ensure:

- [ ] Write tests first (TDD)
- [ ] Implement feature
- [ ] Run tests locally
- [ ] Check code formatting: `./vendor/bin/pint`
- [ ] Commit changes
- [ ] Update documentation

---

## 🔗 Related Files

- **Phase 1 Plan**: [PHASE-1-PLAN.md](PHASE-1-PLAN.md)
- **Database Design**: [docs/requirements/05-database-design.md](docs/requirements/05-database-design.md)
- **API Specification**: [docs/requirements/06-api-specification.md](docs/requirements/06-api-specification.md)
- **Development Guide**: [docs/setup/DEVELOPMENT-GUIDE.md](docs/setup/DEVELOPMENT-GUIDE.md)

---

**Version**: 1.0  
**Created**: 2026-06-08  
**Status**: Ready to Use
