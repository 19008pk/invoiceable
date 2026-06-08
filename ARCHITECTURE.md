# Invoiceable Architecture Overview

## Multi-Tenant Platform Structure

Invoiceable is built as a modern, scalable multi-tenant invoicing platform with the following architecture:

```
┌─────────────────────────────────────────────────────────────┐
│                    Applications Layer                         │
├─────────────────────────────────────────────────────────────┤
│  Web (Next.js)  │  Desktop (Electron)  │  Mobile (React Native) │
└────────┬────────┴──────────┬───────────┴────────────┬────────┘
         │                   │                        │
         └───────────────────┼────────────────────────┘
                             │
         ┌───────────────────┼────────────────────────┐
         │  Shared Packages Layer                      │
         ├───────────────────────────────────────────┤
         │ @invoiceable/domain  @invoiceable/api-client │
         │ @invoiceable/sync    @invoiceable/ui      │
         └───────────────────┬────────────────────────┘
                             │
                    ┌────────▼────────┐
                    │  Laravel API    │
                    │  (Backend)      │
                    ├─────────────────┤
                    │ • Multi-tenancy │
                    │ • Authentication│
                    │ • Business Logic│
                    │ • Database      │
                    └─────────────────┘
```

## Applications

### 1. **API** (`apps/api/`)
Laravel-based REST API providing:
- **Multi-tenant isolation** via database-per-tenant model
- **User authentication & authorization** with role-based access control
- **Tenant management** (CRUD operations, provisioning, deletion)
- **User management** (invitations, roles, permissions)
- **Invoice management** (creation, modification, payment tracking)
- **Audit logging** for compliance and troubleshooting
- **Health checks** and monitoring capabilities

**Key Features:**
- Automatic database provisioning for new tenants
- Soft deletes for data recovery
- Comprehensive error handling
- RESTful API design

### 2. **Web** (`apps/web/`)
Next.js web application for:
- **User authentication** (login, registration, password reset)
- **Tenant management** (create, view, manage organizations)
- **Team management** (invite users, manage roles)
- **Dashboard** with statistics and quick actions
- **Responsive design** for desktop and tablet
- **Real-time updates** via polling/webhooks
- **Offline indication** with automatic retry

**Key Features:**
- Server-side rendering for SEO
- API integration via api-client package
- State management with Zustand
- Type-safe development with TypeScript
- Tailwind CSS for styling

### 3. **Desktop** (`apps/desktop/`)
Electron desktop application with:
- **Offline-first architecture** for uninterrupted work
- **Local data synchronization** with cloud
- **Background sync** when online
- **System notifications** for sync status
- **Secure credential storage** using system keychain
- **Cross-platform** support (Windows, macOS, Linux)

**Key Features:**
- SQLite local database for offline data
- Sync queue management
- Conflict resolution
- Auto-update capability
- Secure IPC communication

### 4. **Mobile** (`apps/mobile/`)
React Native mobile application for:
- **On-the-go access** to invoicing platform
- **Offline capability** with automatic sync
- **Native platform features** (push notifications, camera)
- **Touch-optimized UI** for mobile devices
- **iOS and Android support**

**Key Features:**
- Expo for simplified development
- AsyncStorage for persistent state
- Location and camera integration
- Push notifications
- App store deployment ready

## Packages

### 1. **Domain** (`packages/domain/`)
Shared TypeScript types and interfaces:
- **Tenant**: Organization/business account structure
- **User**: User account with email and authentication
- **TenantUser**: Membership with roles (OWNER, ADMIN, MEMBER)
- **Invoice**: Financial document with line items and status tracking
- **Enums**: TenantStatus, TenantUserRole, InvoiceStatus

**Benefits:**
- Single source of truth for data models
- Type safety across applications
- Consistent API contracts
- Easy model versioning

### 2. **API Client** (`packages/api-client/`)
Unified HTTP client with:
- **Authentication** token management
- **Request/response** interceptors
- **Error handling** with automatic retries
- **Type-safe endpoints** for all API routes
- **Endpoint groups**: Auth, Tenants, Users, Invoices

**Features:**
- Axios-based HTTP client
- Bearer token authentication
- Automatic 401 handling
- Environment-aware configuration
- Request/response logging

### 3. **Sync** (`packages/sync/`)
Offline-first synchronization engine:
- **Operation queue** for pending changes
- **Automatic retry** with exponential backoff
- **Conflict resolution** strategies
- **Status tracking** and monitoring
- **Background sync** at regular intervals

**Features:**
- Persistent queue storage
- Deduplication of operations
- Network status detection
- Event-based notifications
- Atomic operations

### 4. **UI** (`packages/ui/`)
Shared UI components (foundation for future):
- **Button** component interfaces
- **Input** component interfaces
- **Card** component interfaces
- **Table** component templates

**Future Plans:**
- Headless UI components for web
- React Native components for mobile
- Shared design system documentation
- CSS-in-JS styling approach

## Data Flow

### Authentication Flow
```
User Input
    ↓
Web/Mobile/Desktop
    ↓
API Client (api-client package)
    ↓
Laravel API Authentication Endpoint
    ↓
Generate JWT Token
    ↓
Store Token Locally
    ↓
Include in All Requests
```

### Multi-Tenant Isolation
```
User Request
    ↓
API Middleware (ResolveTenant)
    ↓
Extract Tenant from Header/Domain/Route
    ↓
Switch Database Connection to Tenant DB
    ↓
Execute Query in Tenant Database
    ↓
Return Tenant-Specific Data
```

### Offline Sync Flow (Desktop/Mobile)
```
User Action
    ↓
Create Local Change
    ↓
Queue in Sync Engine
    ↓
Update UI Optimistically
    ↓
Every 30 seconds: Check Connection
    ↓
If Online: Send Queued Operations
    ↓
Server Processes
    ↓
Send Acknowledgment
    ↓
Mark Operations as Synced
    ↓
Fetch Latest Updates
    ↓
Update Local Database
```

## Technology Stack

### Backend
- **Language**: PHP 8.4
- **Framework**: Laravel 13.14
- **Database**: MySQL 8.4
- **Cache**: Redis 7
- **Queue**: Redis
- **Testing**: PHPUnit, Feature tests

### Frontend (Web)
- **Framework**: Next.js 15
- **Language**: TypeScript
- **Styling**: Tailwind CSS
- **State**: Zustand
- **Data Fetching**: React Query
- **Auth**: NextAuth.js

### Desktop
- **Framework**: Electron 27+
- **UI**: React 19
- **Bundler**: Vite
- **Database**: SQLite
- **Styling**: Tailwind CSS

### Mobile
- **Framework**: React Native 0.73+
- **Expo**: Version 50
- **Routing**: Expo Router
- **Storage**: AsyncStorage
- **Styling**: React Native StyleSheet

### Shared
- **Language**: TypeScript 5.3+
- **Package Manager**: npm workspaces
- **Build Tool**: Turbo (for monorepo)
- **HTTP**: Axios

## Security Considerations

### Authentication & Authorization
- JWT tokens for stateless authentication
- Role-based access control (RBAC)
- Scoped API endpoints per user role
- Automatic token refresh

### Tenant Isolation
- Database-per-tenant architecture
- Middleware enforces tenant context
- Query builders auto-filter by tenant
- Soft deletes prevent data leakage

### Data Protection
- HTTPS for all communications
- Encrypted sensitive fields in database
- Secure credential storage in desktop
- No sensitive data in browser localStorage

### Audit & Compliance
- Comprehensive audit logging
- User action tracking
- Financial transaction logging
- Compliance-ready reports

## Scalability

### Horizontal Scaling
- Stateless API servers
- Redis for distributed cache
- Database replication supported
- CDN for static assets

### Performance Optimization
- Database indexing strategy
- Query optimization
- Caching layers (Redis)
- API response pagination
- Lazy loading in UI

### Monitoring & Observability
- Health check endpoints
- Error tracking and logging
- Performance monitoring
- Database query profiling

## Development Workflow

### Local Development
1. Start API: `php artisan serve`
2. Start Web: `npm run dev` (in apps/web)
3. Start Desktop: `npm run dev` (in apps/desktop)
4. Start Mobile: `npm run web` (in apps/mobile)

### Testing
- Unit tests for business logic
- Integration tests for API endpoints
- E2E tests for critical workflows
- Desktop/Mobile offline testing

### Deployment
- Docker for API containerization
- Vercel/Netlify for web
- Code signing for desktop (macOS/Windows)
- App Store/Play Store for mobile

## Future Enhancements

### Phase 2
- Payment processing integration
- Advanced reporting and analytics
- Custom invoice templates
- Recurring invoices and subscriptions

### Phase 3
- Client portal for invoice viewing
- Multi-currency support
- Tax calculation automation
- Bank reconciliation

### Phase 4
- AI-powered insights
- Advanced scheduling
- Third-party integrations
- White-label support

## API Documentation

RESTful API endpoints organized by resource:

- **Authentication**: Login, Register, Token Refresh
- **Tenants**: CRUD, Settings, Status Management
- **Users**: Team members, Roles, Invitations
- **Invoices**: CRUD, Line items, PDF generation, Payment tracking
- **Health**: System status, Database checks

See [apps/api/README.md](apps/api/README.md) for detailed API documentation.

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for development guidelines and contribution process.
