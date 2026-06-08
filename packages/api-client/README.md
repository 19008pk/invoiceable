# @invoiceable/api-client

Unified API client for consuming the Invoiceable Laravel API across all applications (web, desktop, mobile).

## Purpose

Provides a type-safe, consistent interface for all API interactions across the platform, with built-in:
- Authentication token management
- Request/response interceptors
- Error handling
- Type safety via domain models

## Usage

### Basic Setup

```typescript
import { api, apiClient } from '@invoiceable/api-client';

// Set authentication token
apiClient.setToken(token);

// Or use the unified API object
api.setToken(token);
```

### Authentication

```typescript
import { api } from '@invoiceable/api-client';

// Login
const response = await api.auth.login({
  email: 'user@example.com',
  password: 'password',
});

localStorage.setItem('token', response.token);
api.setToken(response.token);

// Register
const newUser = await api.auth.register({
  name: 'John Doe',
  email: 'john@example.com',
  password: 'password',
  tenantName: 'Acme Corp',
});

// Logout
await api.auth.logout();

// Refresh token
const refreshed = await api.auth.refreshToken();
```

### Tenant Management

```typescript
import { api } from '@invoiceable/api-client';

// List tenants
const tenants = await api.tenants.list();

// Get specific tenant
const tenant = await api.tenants.get('tenant-id');

// Create tenant
const newTenant = await api.tenants.create({
  name: 'New Company',
  slug: 'new-company',
});

// Update tenant
const updated = await api.tenants.update('tenant-id', {
  name: 'Updated Name',
});

// Delete tenant
await api.tenants.delete('tenant-id');

// Get current tenant
const current = await api.tenants.getCurrentTenant();

// Switch tenant
await api.tenants.switchTenant('tenant-id');
```

### User Management

```typescript
import { api } from '@invoiceable/api-client';

// List users in current tenant
const users = await api.users.listTenantUsers();

// Get user details
const user = await api.users.getTenantUser('user-id');

// Invite user to tenant
const invited = await api.users.inviteUser({
  email: 'newuser@example.com',
  role: TenantUserRole.MEMBER,
});

// Update user role
const updated = await api.users.updateTenantUser('user-id', {
  role: TenantUserRole.ADMIN,
});

// Remove user from tenant
await api.users.removeTenantUser('user-id');

// Accept invitation
await api.users.acceptInvitation(token);
```

### Invoice Management

```typescript
import { api } from '@invoiceable/api-client';

// List invoices
const { data, total } = await api.invoices.list(1, 20);

// Get invoice
const invoice = await api.invoices.get('invoice-id');

// Create invoice
const created = await api.invoices.create({
  customerId: 'customer-id',
  issueDate: new Date(),
  dueDate: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000),
  lineItems: [
    {
      description: 'Service',
      quantity: 1,
      unitPrice: 100,
      taxable: true,
    },
  ],
});

// Update invoice
const updated = await api.invoices.update('invoice-id', {
  status: InvoiceStatus.SENT,
});

// Send invoice
await api.invoices.send('invoice-id');

// Mark as paid
const paid = await api.invoices.markAsPaid('invoice-id', 1000);

// Generate PDF
const pdf = await api.invoices.generatePdf('invoice-id');
```

## API Endpoints

### Authentication (`api.auth`)
- `login(credentials)` - User login
- `register(data)` - User registration
- `logout()` - User logout
- `refreshToken()` - Refresh auth token
- `getCurrentUser()` - Get current user
- `verifyEmail(token)` - Verify email address
- `requestPasswordReset(email)` - Request password reset
- `resetPassword(token, password)` - Reset password

### Tenants (`api.tenants`)
- `list()` - List all tenants
- `get(id)` - Get tenant by ID
- `create(data)` - Create tenant
- `update(id, data)` - Update tenant
- `delete(id)` - Delete tenant
- `getCurrentTenant()` - Get current tenant
- `switchTenant(id)` - Switch to different tenant
- `getTenantSettings(id)` - Get tenant settings
- `updateTenantSettings(id, settings)` - Update tenant settings

### Users (`api.users`)
- `listUsers()` - List all users
- `getUser(id)` - Get user by ID
- `updateUser(id, data)` - Update user
- `deleteUser(id)` - Delete user
- `getCurrentUser()` - Get current user
- `listTenantUsers()` - List users in tenant
- `getTenantUser(id)` - Get tenant user
- `inviteUser(data)` - Invite user to tenant
- `updateTenantUser(id, data)` - Update tenant user
- `removeTenantUser(id)` - Remove user from tenant
- `acceptInvitation(token)` - Accept user invitation
- `resendInvitation(id)` - Resend invitation

### Invoices (`api.invoices`)
- `list(page, limit)` - List invoices with pagination
- `get(id)` - Get invoice by ID
- `create(data)` - Create invoice
- `update(id, data)` - Update invoice
- `delete(id)` - Delete invoice
- `getLineItems(id)` - Get invoice line items
- `addLineItem(id, item)` - Add line item
- `updateLineItem(invoiceId, itemId, item)` - Update line item
- `deleteLineItem(invoiceId, itemId)` - Delete line item
- `send(id)` - Send invoice
- `markAsPaid(id, amountPaid)` - Mark invoice as paid
- `cancel(id)` - Cancel invoice
- `generatePdf(id)` - Generate PDF invoice

## Error Handling

```typescript
import { api } from '@invoiceable/api-client';

try {
  const user = await api.auth.login(credentials);
} catch (error) {
  if (error.response?.status === 401) {
    // Handle unauthorized
  } else if (error.response?.status === 422) {
    // Handle validation errors
    console.log(error.response.data.errors);
  } else {
    // Handle other errors
    console.error(error);
  }
}
```

## Configuration

Set the API base URL via environment variables:

```
NEXT_PUBLIC_API_URL=http://localhost:8000/api
VITE_API_URL=http://localhost:8000/api
EXPO_PUBLIC_API_URL=http://localhost:8000/api
```

## Building

```bash
npm run build
```

Generates TypeScript definitions and JavaScript output in `dist/`.

## Testing

```typescript
// Mock for testing
const mockApiClient = {
  get: jest.fn(),
  post: jest.fn(),
  put: jest.fn(),
  delete: jest.fn(),
};
```
