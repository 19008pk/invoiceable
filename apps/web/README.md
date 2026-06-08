# Invoiceable Web Application

Next.js-based web frontend for the Invoiceable multi-tenant invoicing platform.

## Features (Phase 1)

- **Authentication**: User login and registration with tenant creation
- **Tenant Management**: Create, view, and manage organizations
- **User Management**: Invite users, manage roles and permissions
- **Dashboard**: Overview of tenants, users, and invoices
- **Settings**: User profile management

## Getting Started

### Prerequisites

- Node.js 18+
- npm or yarn

### Installation

```bash
npm install
```

### Development

```bash
npm run dev
```

Open [http://localhost:3000](http://localhost:3000) in your browser.

### Environment Setup

Copy `.env.example` to `.env.local` and update the API URL:

```bash
cp .env.example .env.local
```

### Building for Production

```bash
npm run build
npm start
```

## Project Structure

```
src/
  app/
    auth/          # Authentication pages (login, register)
    dashboard/     # Protected dashboard pages
    layout.tsx     # Root layout
    page.tsx       # Home page
  components/      # Reusable React components
  lib/            # Utility functions and helpers
```

## Technologies

- **Next.js 15**: React framework with App Router
- **TypeScript**: Type-safe development
- **Tailwind CSS**: Utility-first styling
- **React Query**: Server state management
- **Zustand**: Client state management
- **NextAuth.js**: Authentication

## API Integration

The web app connects to the Laravel API at:
- Development: `http://localhost:8000/api`
- Production: Set via `NEXT_PUBLIC_API_URL` environment variable

## Testing

```bash
npm test
```

## Deployment

Deploy to Vercel, Netlify, or any Node.js hosting:

```bash
npm run build
```

See [Next.js deployment documentation](https://nextjs.org/docs/deployment) for details.
