# @invoiceable/domain

Shared domain models and business logic for the Invoiceable platform.

## Purpose

This package contains TypeScript interfaces and enums that define the core domain models used across all applications (web, desktop, mobile). It ensures type safety and consistency across the entire platform.

## Models

### Tenant
Represents an organization/business account in the multi-tenant platform.

```typescript
interface Tenant {
  id: string;
  name: string;
  slug: string;
  status: TenantStatus;
  createdAt: Date;
  updatedAt: Date;
  deletedAt?: Date;
}

enum TenantStatus {
  PENDING = 'PENDING',
  PROVISIONING = 'PROVISIONING',
  ACTIVE = 'ACTIVE',
  SUSPENDED = 'SUSPENDED',
  FAILED = 'FAILED',
}
```

### User
Represents a user account in the system.

```typescript
interface User {
  id: string;
  name: string;
  email: string;
  emailVerifiedAt?: Date;
  createdAt: Date;
  updatedAt: Date;
  deletedAt?: Date;
}
```

### TenantUser
Represents membership of a user in a tenant, including role and status.

```typescript
interface TenantUser {
  id: string;
  tenantId: string;
  userId: string;
  role: TenantUserRole;
  isActive: boolean;
  invitedAt?: Date;
  joinedAt?: Date;
  createdAt: Date;
  updatedAt: Date;
}

enum TenantUserRole {
  OWNER = 'OWNER',
  ADMIN = 'ADMIN',
  MEMBER = 'MEMBER',
}
```

### Invoice
Represents a financial document for billing customers.

```typescript
interface Invoice {
  id: string;
  tenantId: string;
  invoiceNumber: string;
  status: InvoiceStatus;
  customerId: string;
  issueDate: Date;
  dueDate: Date;
  subtotal: number;
  tax: number;
  total: number;
  notes?: string;
  createdAt: Date;
  updatedAt: Date;
  deletedAt?: Date;
}

enum InvoiceStatus {
  DRAFT = 'DRAFT',
  SENT = 'SENT',
  VIEWED = 'VIEWED',
  PARTIAL = 'PARTIAL',
  PAID = 'PAID',
  OVERDUE = 'OVERDUE',
  CANCELLED = 'CANCELLED',
}
```

## Usage

Import domain models in your application:

```typescript
import type {
  Tenant,
  TenantStatus,
  User,
  TenantUser,
  TenantUserRole,
  Invoice,
  InvoiceStatus
} from '@invoiceable/domain';

// Use in your components or services
const tenant: Tenant = {
  id: '1',
  name: 'Acme Corp',
  slug: 'acme-corp',
  status: TenantStatus.ACTIVE,
  createdAt: new Date(),
  updatedAt: new Date(),
};
```

## Guidelines

1. **Types Only**: This package contains only types and interfaces, no implementation
2. **Platform Agnostic**: Models should work on web, desktop, and mobile
3. **Version Compatibility**: Keep models compatible across all applications
4. **No External Dependencies**: Avoid external dependencies to keep the package lightweight

## Contributing

When adding new domain models:

1. Create a new TypeScript file in `src/models/`
2. Define interfaces and enums clearly
3. Include request/response DTOs where applicable
4. Export from `src/index.ts`
5. Update this README with the new model documentation

## Building

```bash
npm run build
```

Generates TypeScript definitions and JavaScript output in `dist/`.
