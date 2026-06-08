# Phase 1 Implementation Plan: Laravel Tenancy and Core Platform

**Goal**: Build the secure Laravel tenancy base that every later module depends on.

**Duration Estimate**: 4-6 weeks  
**Team Size**: 2-3 developers  
**Status**: Planning

---

## 📋 Phase 1 Deliverables Breakdown

### 1. Authentication System
- [ ] Login endpoint (email + password)
- [ ] JWT token generation and refresh
- [ ] Password reset flow (request → email → reset)
- [ ] Logout (token blacklist/revocation)
- [ ] Account lock-out after failed attempts
- [ ] Session management

**Related Files**:
- `app/Http/Controllers/Api/Auth/LoginController.php`
- `app/Http/Controllers/Api/Auth/RegisterController.php`
- `app/Http/Controllers/Api/Auth/PasswordResetController.php`
- `app/Services/Auth/AuthenticationService.php`
- Routes: `routes/api.php` (auth endpoints)

---

### 2. Tenant Registration & Provisioning
- [ ] Tenant creation endpoint
- [ ] Tenant slug validation (unique, format validation)
- [ ] Tenant database creation
- [ ] Tenant migration execution
- [ ] Provisioning status tracking
- [ ] Provisioning webhook (async job)

**Related Files**:
- `app/Http/Controllers/Api/TenantController.php`
- `app/Services/Tenancy/TenantProvisioner.php`
- `app/Jobs/ProvisionTenantJob.php`
- `database/migrations/` (central migrations)
- Routes: `routes/api.php` (tenant endpoints)

---

### 3. Tenant Database & Migrations
- [ ] Tenant database naming convention (`tenant_{id}`)
- [ ] Tenant database connection manager
- [ ] Central database schema (tenants table)
- [ ] Tenant-specific migrations
- [ ] Migration runner for new tenants
- [ ] Database isolation enforcement

**Related Files**:
- `app/Models/Tenant.php`
- `app/Services/Tenancy/TenantDatabaseManager.php`
- `app/Services/Tenancy/TenantMigrationRunner.php`
- `config/database.php` (tenant connection)
- `database/migrations/` (both central and tenant)

---

### 4. Tenant Resolution
- [ ] Subdomain resolution (api.tenant1.local)
- [ ] Custom domain resolution
- [ ] Route parameter resolution (/api/tenant1/...)
- [ ] Selected tenant context (tenant_id in request)
- [ ] Tenant middleware (automatic tenant switching)
- [ ] Resolution caching

**Related Files**:
- `app/Middleware/ResolveTenant.php` (EXISTING - enhance)
- `app/Services/Tenancy/TenantResolver.php`
- `app/Services/Tenancy/TenantResolutionException.php`
- Routes: `routes/api.php` (tenant-scoped routes)

---

### 5. Organization/Business Profile
- [ ] Business profile model (name, logo, address, tax ID)
- [ ] Settings per tenant (invoice prefix, currency, timezone)
- [ ] Profile management endpoints
- [ ] Logo upload & storage
- [ ] Profile verification status

**Related Files**:
- `app/Models/BusinessProfile.php`
- `app/Http/Controllers/Api/BusinessProfileController.php`
- `app/Services/BusinessProfileService.php`
- `database/migrations/tenant/` (business_profiles table)
- Routes: `routes/api.php` (business profile endpoints)

---

### 6. User Management & Invitations
- [ ] User model with tenant relationship
- [ ] User invitations (email-based)
- [ ] Invitation acceptance & onboarding
- [ ] User activation
- [ ] User deactivation/removal
- [ ] Team member list

**Related Files**:
- `app/Models/User.php` (enhance)
- `app/Models/TenantUser.php` (pivot model)
- `app/Models/UserInvitation.php`
- `app/Http/Controllers/Api/UserController.php`
- `app/Http/Controllers/Api/InvitationController.php`
- `app/Services/UserInvitationService.php`
- `app/Jobs/SendInvitationEmailJob.php`
- `database/migrations/tenant/` (users, invitations tables)

---

### 7. Roles & Permissions
- [ ] Role model (owner, admin, user)
- [ ] Permission model (define all permissions)
- [ ] Role-permission mapping
- [ ] User-role assignment
- [ ] Permission enforcement middleware
- [ ] Role-based access control

**Related Files**:
- `app/Models/Role.php`
- `app/Models/Permission.php`
- `app/Models/TenantUserRole.php` (pivot)
- `app/Services/AuthorizationService.php`
- `app/Middleware/CheckPermission.php`
- `database/migrations/tenant/` (roles, permissions tables)

**Permissions to Define**:
- User Management: create, read, update, delete, invite
- Business Profile: view, edit
- Customers: full CRUD
- Products: full CRUD
- Invoices: full CRUD
- Payments: record, void
- Reports: view
- Settings: manage

---

### 8. Device Registration & Management
- [ ] Device model (token, user agent, last login)
- [ ] Device registration endpoint
- [ ] Device list & deactivation
- [ ] Multi-device session handling
- [ ] Device revocation

**Related Files**:
- `app/Models/Device.php`
- `app/Http/Controllers/Api/DeviceController.php`
- `app/Services/DeviceManagementService.php`
- `database/migrations/tenant/` (devices table)
- Routes: `routes/api.php` (device endpoints)

---

### 9. Audit Log Foundation
- [ ] Audit log model
- [ ] Audit event tracking (login, data changes)
- [ ] User action logging
- [ ] Sensitive action flagging
- [ ] Audit log retrieval API
- [ ] Retention policy

**Related Files**:
- `app/Models/AuditLog.php`
- `app/Services/AuditLogService.php`
- `app/Listeners/LogSensitiveAction.php`
- `database/migrations/tenant/` (audit_logs table)
- Routes: `routes/api.php` (audit log endpoints)

**Events to Track**:
- User login
- User logout
- User invitation sent
- User role changed
- User deactivated
- Business profile updated
- Permission changed
- Device registered
- Device revoked

---

### 10. Basic App Shell & API
- [ ] Dashboard endpoint (empty state)
- [ ] Navigation API (what can user access)
- [ ] Settings endpoint
- [ ] User profile endpoint
- [ ] Tenant info endpoint

**Related Files**:
- `app/Http/Controllers/Api/DashboardController.php`
- `app/Http/Controllers/Api/SettingsController.php`
- `app/Http/Controllers/Api/ProfileController.php`
- Routes: `routes/api.php` (shell endpoints)

---

## 🗄️ Database Schema Overview

### Central Database Tables
```sql
-- invoiceable (central)
users                 -- Global users
tenants              -- Tenant instances
tenant_domains       -- Custom domains per tenant
tenant_database_connections  -- DB connection info
tenant_settings      -- Tenant-wide settings
audit_logs (central) -- System-level audit events
```

### Tenant Database Tables
```sql
-- tenant_{id} (per-tenant)
users                -- Tenant users (copy from central)
roles                -- Tenant roles
permissions          -- Tenant permissions
user_roles           -- User-role mappings
user_invitations     -- Pending invitations
devices              -- User devices
business_profiles    -- Organization info
tenant_settings      -- Tenant-specific settings
audit_logs           -- Tenant audit events
```

---

## 📊 Implementation Roadmap

### Sprint 1 (Week 1-2): Foundation
**Focus**: Core tenancy and database architecture

- [ ] Enhance Tenant model with all relationships
- [ ] Implement TenantResolver middleware
- [ ] Create tenant database connection manager
- [ ] Set up central & tenant migration structure
- [ ] Create TenantProvisioner service
- [ ] Test tenant resolution and database switching

**Deliverable**: Developers can create and switch between tenants programmatically

---

### Sprint 2 (Week 2-3): Authentication & Users
**Focus**: User authentication and tenant user management

- [ ] Implement authentication endpoints (login, refresh, logout)
- [ ] Create User model enhancements
- [ ] Implement TenantUser relationship
- [ ] Create UserInvitationService
- [ ] Build user management endpoints
- [ ] Implement user activation flow

**Deliverable**: Users can register, login, and manage team members

---

### Sprint 3 (Week 3-4): Authorization & Roles
**Focus**: Permissions and role-based access control

- [ ] Create Role and Permission models
- [ ] Implement role-permission mapping
- [ ] Create AuthorizationService
- [ ] Build CheckPermission middleware
- [ ] Create role management endpoints
- [ ] Seed default roles and permissions

**Deliverable**: Role-based access control is enforced across all endpoints

---

### Sprint 4 (Week 4-5): Audit & Security
**Focus**: Audit logging and security features

- [ ] Implement AuditLog model
- [ ] Create audit event listeners
- [ ] Build audit log API
- [ ] Implement device management
- [ ] Add account lockout protection
- [ ] Test audit trail for sensitive operations

**Deliverable**: All user actions are tracked and auditable

---

### Sprint 5 (Week 5-6): Polish & Testing
**Focus**: Integration, testing, and documentation

- [ ] Write integration tests for all flows
- [ ] Create comprehensive API documentation
- [ ] Performance testing (concurrent tenant switching)
- [ ] Security audit
- [ ] Create developer guide for tenancy
- [ ] Demo and refinement

**Deliverable**: Phase 1 features are tested, documented, and ready for Phase 2

---

## 🔑 Key Architecture Decisions

### Database Isolation
- **Strategy**: Database-per-tenant (separate MySQL database per tenant)
- **Resolution**: Dynamic connection switching via middleware
- **Benefits**: Complete data isolation, compliance-friendly

### Authentication
- **Strategy**: JWT tokens with refresh tokens
- **Session**: Stateless, but device registration for tracking
- **Flow**: Login → access token + refresh token → use access token

### Permissions Model
- **Strategy**: Role-based access control (RBAC)
- **Granularity**: Per-action permissions (create, read, update, delete)
- **Assignment**: User → Role → Permissions

### Audit Trail
- **Strategy**: Event-driven logging
- **Granularity**: User action + timestamp + IP + device
- **Retention**: Keep indefinitely for financial compliance

---

## 📁 File Structure

```
apps/api/
├── app/
│   ├── Console/
│   │   └── Commands/
│   │       ├── CreateTenantCommand.php (EXISTING)
│   │       └── ProvisionTenantCommand.php (EXISTING)
│   ├── Enums/
│   │   ├── TenantStatus.php (EXISTING)
│   │   ├── UserRole.php (NEW)
│   │   └── AuditEventType.php (NEW)
│   ├── Http/
│   │   ├── Controllers/Api/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php (NEW)
│   │   │   │   ├── RegisterController.php (NEW)
│   │   │   │   └── PasswordResetController.php (NEW)
│   │   │   ├── TenantController.php (ENHANCE)
│   │   │   ├── UserController.php (NEW)
│   │   │   ├── InvitationController.php (NEW)
│   │   │   ├── RoleController.php (NEW)
│   │   │   ├── PermissionController.php (NEW)
│   │   │   ├── DeviceController.php (NEW)
│   │   │   ├── AuditLogController.php (NEW)
│   │   │   ├── BusinessProfileController.php (NEW)
│   │   │   ├── DashboardController.php (NEW)
│   │   │   ├── ProfileController.php (NEW)
│   │   │   └── SettingsController.php (NEW)
│   │   └── Middleware/
│   │       ├── ResolveTenant.php (ENHANCE)
│   │       ├── CheckPermission.php (NEW)
│   │       └── LogAuditEvent.php (NEW)
│   ├── Models/
│   │   ├── Tenant.php (ENHANCE)
│   │   ├── TenantDatabase.php (EXISTING)
│   │   ├── TenantDomain.php (EXISTING)
│   │   ├── User.php (ENHANCE)
│   │   ├── TenantUser.php (NEW)
│   │   ├── Role.php (NEW)
│   │   ├── Permission.php (NEW)
│   │   ├── UserInvitation.php (NEW)
│   │   ├── Device.php (NEW)
│   │   ├── AuditLog.php (NEW)
│   │   └── BusinessProfile.php (NEW)
│   ├── Services/
│   │   ├── Tenancy/
│   │   │   ├── TenantManager.php (ENHANCE)
│   │   │   ├── TenantProvisioner.php (ENHANCE)
│   │   │   ├── TenantResolver.php (ENHANCE)
│   │   │   └── TenantDatabaseManager.php (NEW)
│   │   ├── Auth/
│   │   │   ├── AuthenticationService.php (NEW)
│   │   │   ├── PasswordResetService.php (NEW)
│   │   │   └── TokenService.php (NEW)
│   │   ├── UserInvitationService.php (NEW)
│   │   ├── AuthorizationService.php (NEW)
│   │   ├── DeviceManagementService.php (NEW)
│   │   ├── AuditLogService.php (NEW)
│   │   └── BusinessProfileService.php (NEW)
│   ├── Jobs/
│   │   ├── ProvisionTenantJob.php (ENHANCE)
│   │   ├── SendInvitationEmailJob.php (NEW)
│   │   └── LogAuditEventJob.php (NEW)
│   ├── Events/
│   │   ├── UserLoggedIn.php (NEW)
│   │   ├── UserInvitationSent.php (NEW)
│   │   ├── UserRoleChanged.php (NEW)
│   │   └── SensitiveActionPerformed.php (NEW)
│   ├── Listeners/
│   │   └── LogAuditEvent.php (NEW)
│   ├── Exceptions/
│   │   ├── TenantResolutionException.php (EXISTING)
│   │   ├── UnauthorizedException.php (NEW)
│   │   └── PermissionDeniedException.php (NEW)
│   └── Providers/
│       ├── AppServiceProvider.php (ENHANCE)
│       └── AuthServiceProvider.php (ENHANCE)
│
├── config/
│   ├── auth.php (ENHANCE)
│   ├── database.php (ENHANCE)
│   └── tenancy.php (NEW)
│
├── database/
│   ├── migrations/
│   │   ├── central/ (NEW - for central database)
│   │   │   ├── 2026_06_08_000001_create_tenants_table.php
│   │   │   ├── 2026_06_08_000002_create_tenant_domains_table.php
│   │   │   ├── 2026_06_08_000003_create_users_table.php
│   │   │   └── 2026_06_08_000004_create_audit_logs_table.php
│   │   └── tenant/ (NEW - for tenant databases)
│   │       ├── 2026_06_08_000001_create_tenant_users_table.php
│   │       ├── 2026_06_08_000002_create_roles_table.php
│   │       ├── 2026_06_08_000003_create_permissions_table.php
│   │       ├── 2026_06_08_000004_create_user_roles_table.php
│   │       ├── 2026_06_08_000005_create_user_invitations_table.php
│   │       ├── 2026_06_08_000006_create_devices_table.php
│   │       ├── 2026_06_08_000007_create_business_profiles_table.php
│   │       ├── 2026_06_08_000008_create_tenant_settings_table.php
│   │       └── 2026_06_08_000009_create_audit_logs_table.php
│   └── seeders/
│       ├── CentralDatabaseSeeder.php (NEW)
│       └── TenantDatabaseSeeder.php (NEW)
│
├── routes/
│   └── api.php (ENHANCE - add Phase 1 routes)
│
└── tests/
    ├── Feature/
    │   ├── Auth/
    │   │   ├── LoginTest.php (NEW)
    │   │   ├── RegisterTest.php (NEW)
    │   │   └── PasswordResetTest.php (NEW)
    │   ├── Tenancy/
    │   │   ├── TenantCreationTest.php (NEW)
    │   │   ├── TenantResolutionTest.php (EXISTING - enhance)
    │   │   └── TenantProvisioningTest.php (NEW)
    │   ├── Users/
    │   │   ├── UserManagementTest.php (NEW)
    │   │   └── UserInvitationTest.php (NEW)
    │   ├── Authorization/
    │   │   ├── RoleBasedAccessTest.php (NEW)
    │   │   └── PermissionEnforcementTest.php (NEW)
    │   └── Audit/
    │       └── AuditLoggingTest.php (NEW)
    └── Unit/
        ├── Services/
        │   └── TenantProvisionerTest.php (ENHANCE)
        └── Models/
            └── TenantTest.php (NEW)
```

---

## 🚀 Getting Started Checklist

### Phase 1 Development Checklist

#### Database & Tenancy
- [ ] Design and document tenant resolution strategy
- [ ] Create tenant database manager service
- [ ] Implement dynamic connection switching
- [ ] Create central vs. tenant migration structure
- [ ] Write tests for tenant isolation

#### Authentication
- [ ] Implement JWT token generation
- [ ] Create login/logout endpoints
- [ ] Implement password reset flow
- [ ] Add token refresh mechanism
- [ ] Write auth tests

#### User Management
- [ ] Create TenantUser model
- [ ] Implement user invitation system
- [ ] Build user management endpoints
- [ ] Create email templates
- [ ] Write user management tests

#### Authorization
- [ ] Define all permissions
- [ ] Create Role and Permission models
- [ ] Implement RBAC
- [ ] Create CheckPermission middleware
- [ ] Write authorization tests

#### Audit Logging
- [ ] Create AuditLog model
- [ ] Implement event listeners
- [ ] Build audit API
- [ ] Write audit tests

#### Testing & Documentation
- [ ] Write comprehensive test suite
- [ ] Document API endpoints
- [ ] Create tenancy developer guide
- [ ] Document database strategy
- [ ] Create deployment guide

---

## 📊 Success Criteria (Exit Criteria)

By the end of Phase 1, the following must be true:

✅ **Users can sign in** - Authentication works for all users  
✅ **Belong to a tenant** - Each user is associated with exactly one tenant  
✅ **Access only permitted data** - Permissions are enforced at all levels  
✅ **New tenants can be provisioned** - With separate database and defaults  
✅ **Database connection switching is tested** - Tenant isolation verified  
✅ **Owners/admins can manage users** - Full user management capability  
✅ **Roles work as designed** - Permission enforcement verified  
✅ **Audit trail is complete** - All sensitive actions logged  
✅ **API is documented** - OpenAPI/Swagger documentation complete  
✅ **Tests pass** - All tests green, >80% coverage  

---

## 🔗 Related Documentation

- **System Architecture**: [docs/requirements/03-system-architecture.md](../docs/requirements/03-system-architecture.md)
- **Database Design**: [docs/requirements/05-database-design.md](../docs/requirements/05-database-design.md)
- **API Specification**: [docs/requirements/06-api-specification.md](../docs/requirements/06-api-specification.md)
- **Security Design**: [docs/requirements/10-security-design.md](../docs/requirements/10-security-design.md)
- **Roadmap**: [docs/requirements/14-roadmap.md](../docs/requirements/14-roadmap.md)

---

## 📞 Next Steps

1. **Review & Approve** - Get team consensus on plan
2. **Create Epics** - Break into development tasks
3. **Assign Sprints** - Distribute across sprints
4. **Start Sprint 1** - Begin foundation work
5. **Daily Standups** - Track progress and blockers

---

**Version**: 1.0  
**Created**: 2026-06-08  
**Status**: Draft - Ready for Review
