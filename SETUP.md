# Invoiceable Multi-Tenant Platform - Complete Setup Guide

This guide walks you through setting up the complete Invoiceable platform with all applications and packages.

## Architecture Overview

Invoiceable is organized as a monorepo with the following structure:

```
invoiceable/
├── apps/
│   ├── api/          # Laravel backend API
│   ├── web/          # Next.js web application
│   ├── desktop/      # Electron desktop application
│   └── mobile/       # React Native mobile application
├── packages/
│   ├── domain/       # Shared domain models and types
│   ├── api-client/   # Unified API client
│   ├── ui/          # Shared UI components
│   └── sync/        # Offline-first sync engine
└── docs/            # Documentation
```

## Prerequisites

### Required
- Node.js 18 or higher
- npm or yarn
- Git

### Optional (for specific apps)
- **Desktop**: No additional prerequisites
- **Mobile**: 
  - Expo CLI: `npm install -g expo-cli`
  - For iOS: Xcode (Mac only)
  - For Android: Android Studio
- **API**: Docker (for MySQL and Redis)

## Quick Start (5 minutes)

### 1. Clone and Install

```bash
git clone https://github.com/invoiceable/invoiceable.git
cd invoiceable
npm install
```

### 2. Start the API

```bash
cd apps/api
cp .env.example .env.local
# Update .env.local with your database credentials
php artisan migrate
php artisan serve
```

The API will be available at `http://localhost:8000`

### 3. Start the Web App

```bash
cd apps/web
cp .env.example .env.local
npm run dev
```

Visit `http://localhost:3000` in your browser.

## Detailed Setup by Application

### API (Laravel)

See [apps/api/README.md](apps/api/README.md) for detailed setup.

**Quick commands:**
```bash
cd apps/api
npm install          # Or: composer install
php artisan serve    # Start development server
php artisan migrate  # Run migrations
php artisan db:seed  # Seed with test data
php artisan test     # Run tests
```

### Web (Next.js)

See [apps/web/README.md](apps/web/README.md) for detailed setup.

**Quick commands:**
```bash
cd apps/web
npm install
npm run dev          # Start development server
npm run build        # Build for production
npm run test         # Run tests
npm run lint         # Lint code
```

### Desktop (Electron)

See [apps/desktop/README.md](apps/desktop/README.md) for detailed setup.

**Quick commands:**
```bash
cd apps/desktop
npm install
npm run dev          # Start in development
npm run build        # Create installers
npm test             # Run tests
```

### Mobile (React Native)

See [apps/mobile/README.md](apps/mobile/README.md) for detailed setup.

**Quick commands:**
```bash
cd apps/mobile
npm install
npm run web          # Start web preview
npm run ios          # Start iOS simulator
npm run android      # Start Android emulator
npm run build:ios    # Build for iOS
npm run build:android # Build for Android
```

## Monorepo Commands

Run commands across all workspaces:

```bash
# Install dependencies everywhere
npm install

# Build all packages
npm run build

# Run tests everywhere
npm run test

# Type check all packages
npm run type-check

# Lint all packages
npm run lint
```

## Environment Configuration

Each application needs environment variables. Copy the example files and update them:

```bash
# API
cp apps/api/.env.example apps/api/.env.local

# Web
cp apps/web/.env.example apps/web/.env.local

# Desktop
cp apps/desktop/.env.example apps/desktop/.env

# Mobile
cp apps/mobile/.env.example apps/mobile/.env.local
```

Key environment variables:

| App | Variable | Value |
|-----|----------|-------|
| Web | `NEXT_PUBLIC_API_URL` | `http://localhost:8000/api` |
| Desktop | `VITE_API_URL` | `http://localhost:8000/api` |
| Mobile | `EXPO_PUBLIC_API_URL` | `http://localhost:8000/api` |
| API | `DB_CONNECTION` | `mysql` |
| API | `QUEUE_CONNECTION` | `redis` |

## Database Setup (API)

The API requires MySQL and Redis.

### Using Docker (Recommended)

```bash
cd apps/api
docker-compose up -d
```

### Manual Setup

1. Create MySQL database:
```sql
CREATE DATABASE invoiceable;
CREATE USER 'invoiceable'@'localhost' IDENTIFIED BY 'password';
GRANT ALL PRIVILEGES ON invoiceable.* TO 'invoiceable'@'localhost';
```

2. Update `.env.local`:
```
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=invoiceable
DB_USERNAME=invoiceable
DB_PASSWORD=password
```

3. Run migrations:
```bash
php artisan migrate
```

## Development Workflow

### Working on a Feature

1. Create a feature branch:
```bash
git checkout -b feature/amazing-feature
```

2. Make changes across apps/packages as needed

3. Test locally:
```bash
npm run test
npm run type-check
npm run lint
```

4. Commit with descriptive messages:
```bash
git add .
git commit -m "feat(web): add tenant switcher component"
```

5. Push and create a pull request:
```bash
git push origin feature/amazing-feature
```

### Debugging

Each app has its own debugging setup:

- **API**: Laravel debugging in `storage/logs/laravel.log`
- **Web**: Browser DevTools (F12)
- **Desktop**: DevTools accessible via menu
- **Mobile**: Expo CLI or React Native debugger

## Testing

Run tests for specific app or all:

```bash
# Test API
cd apps/api && npm test

# Test Web
cd apps/web && npm test

# Test all
npm run test
```

## Building for Production

### API

```bash
cd apps/api
composer install --no-dev
php artisan config:cache
php artisan route:cache
```

### Web

```bash
cd apps/web
npm run build
npm start
```

Deploy to Vercel, Netlify, or any Node.js host.

### Desktop

```bash
cd apps/desktop
npm run build
```

Creates installers for Windows, macOS, and Linux.

### Mobile

```bash
cd apps/mobile
npm run build:ios    # For App Store
npm run build:android # For Google Play
```

## Troubleshooting

### "Cannot find module '@invoiceable/...'"

Ensure packages are built:
```bash
npm run build
```

### API connection refused

Check if API is running:
```bash
curl http://localhost:8000/api/health
```

### Database migration errors

Drop and recreate database:
```bash
cd apps/api
php artisan migrate:fresh --seed
```

### Port already in use

Change port or kill existing process:
```bash
# Web: Use PORT=3001 npm run dev
# API: Use php artisan serve --port 8001
# Desktop: Change vite.config.ts
```

## Documentation

- [API Documentation](apps/api/README.md)
- [Web Documentation](apps/web/README.md)
- [Desktop Documentation](apps/desktop/README.md)
- [Mobile Documentation](apps/mobile/README.md)
- [Domain Models](packages/domain/README.md)
- [API Client](packages/api-client/README.md)
- [Sync Engine](packages/sync/README.md)

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for contribution guidelines.

## Support

For issues, questions, or suggestions:
1. Check existing documentation
2. Search GitHub issues
3. Create a new issue with reproduction steps

## License

MIT License - see LICENSE file for details
