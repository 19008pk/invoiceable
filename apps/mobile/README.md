# Invoiceable Mobile Application

React Native + Expo mobile application for Invoiceable.

## Features (Phase 1)

- **Authentication**: User login and registration
- **Tenant Management**: View and switch between organizations
- **User Management**: View team members and roles
- **Dashboard**: Mobile-friendly overview
- **Settings**: User profile management
- **Offline Support**: Works with offline-first sync

## Getting Started

### Prerequisites

- Node.js 18+
- Expo CLI: `npm install -g expo-cli`
- iOS: Xcode (for building iOS app)
- Android: Android Studio (for building Android app)

### Installation

```bash
npm install
```

### Development

#### Web
```bash
npm run web
```

#### iOS
```bash
npm run ios
```

#### Android
```bash
npm run android
```

### Environment Setup

Copy `.env.example` to `.env.local`:

```bash
cp .env.example .env.local
```

## Project Structure

```
src/
  app/
    _layout.tsx       # Root layout with navigation
    index.tsx         # Home screen
    auth/
      login.tsx       # Login screen
      register.tsx    # Registration screen
    dashboard/
      index.tsx       # Dashboard screen
      tenants.tsx     # Organizations screen
      users.tsx       # Users screen
      settings.tsx    # Settings screen
  components/         # Reusable components
  services/          # API and business logic
  store/            # State management
  types/            # TypeScript type definitions
```

## Technologies

- **React Native 0.73**: Native mobile framework
- **Expo 50**: Development and deployment platform
- **Expo Router 3.4**: File-based routing
- **TypeScript**: Type-safe development
- **Zustand**: State management
- **Axios**: HTTP client
- **AsyncStorage**: Local data persistence

## Building for Deployment

### iOS
```bash
npm run build:ios
```

### Android
```bash
npm run build:android
```

Uses EAS Build for managed builds. Configure credentials:
```bash
eas credentials
```

## API Integration

The mobile app connects to the Laravel API at:
- Development: `http://localhost:8000/api`
- Production: Set via `EXPO_PUBLIC_API_URL` environment variable

## Testing

```bash
npm test
```

## Offline Sync

The application includes offline-first capabilities:

1. **Local Storage**: AsyncStorage for offline data
2. **Background Sync**: Automatic sync when online
3. **Conflict Resolution**: Handles concurrent changes
4. **Connection Detection**: Uses NetInfo for connectivity

## Distribution

### Test Flight (iOS)
```bash
eas submit --platform ios
```

### Google Play (Android)
```bash
eas submit --platform android
```

## Troubleshooting

### Port already in use
Change Expo port:
```bash
expo start -p 8081
```

### Clear cache
```bash
expo start --clear
```

### Reset project
```bash
rm -rf node_modules .expo
npm install
```

## Documentation

- [Expo Documentation](https://docs.expo.dev)
- [React Native Documentation](https://reactnative.dev)
- [Expo Router Documentation](https://docs.expo.dev/routing/introduction/)
