# Invoiceable Desktop Application

Electron-based desktop application for Invoiceable with offline-first capabilities and automatic sync.

## Features (Phase 1)

- **Offline-First**: Work without internet, sync when online
- **Local Database**: SQLite for offline data storage
- **Auto Sync**: Background sync with the server
- **Notifications**: System notifications for sync status and updates
- **User Authentication**: Login and tenant selection
- **Dashboard**: Overview and sync status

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

This will start the Vite dev server and Electron in development mode.

### Environment Setup

Copy `.env.example` to `.env` and update the API URL:

```bash
cp .env.example .env
```

### Building

```bash
npm run build
```

Creates platform-specific installers in the `dist` directory.

## Architecture

### Main Process (Electron)
- Window management
- IPC communication with renderer
- File system operations
- Sync engine coordination

### Renderer Process (React)
- UI components
- State management
- API communication
- Local database queries

### Preload Script
- Secure IPC bridge between main and renderer
- Exposes safe APIs to the renderer

## Project Structure

```
src/
  main.ts           # Electron main process
  preload.ts        # Preload script for IPC
  main.tsx          # React entry point
  App.tsx           # Main React component
  components/       # Reusable UI components
  services/         # Business logic services
  store/           # State management
  db/              # Database interactions
index.html         # HTML template
```

## Technologies

- **Electron**: Desktop application framework
- **React 19**: UI framework
- **TypeScript**: Type-safe development
- **Vite**: Fast bundler
- **Tailwind CSS**: Styling
- **SQLite**: Local offline database
- **Zustand**: State management

## Offline Sync

The application includes automatic sync capabilities:

1. **Local Changes**: All changes are stored locally first
2. **Background Sync**: Periodic sync with the server
3. **Conflict Resolution**: Handles concurrent changes
4. **Queue Management**: Manages sync queue and retries

## Security

- Context isolation between main and renderer processes
- No node integration in renderer
- Secure IPC communication via preload script
- Token-based API authentication

## Deployment

Uses electron-builder for creating platform-specific installers:
- Windows: `.exe` installer
- macOS: `.dmg` image
- Linux: `.AppImage` and `.deb` packages

## Testing

```bash
npm test
```

## Troubleshooting

### Blank Window

Ensure Vite dev server is running:
```bash
npm run dev-vite
```

### Build Issues

Clear build artifacts and rebuild:
```bash
rm -rf dist build
npm run build
```
