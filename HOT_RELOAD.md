# 🔥 Hot Reloading Setup

Invoiceable now supports hot reloading for both the API and Web applications. Changes to your source code will be reflected instantly without restarting containers.

## 🚀 Getting Started

### Development Mode (with Hot Reload)

```bash
./dev.sh
```

This will:
- ✅ Start all services with hot reloading enabled
- ✅ Mount source code directories as volumes
- ✅ Run Laravel in development mode
- ✅ Run Next.js in development mode
- ✅ Enable file watching and automatic reloads

### Production Mode

```bash
./prod.sh
```

This will:
- ✅ Start all services optimized for production
- ✅ Run with production builds
- ✅ No hot reloading (not needed in production)

---

## 🔥 How Hot Reloading Works

### API (Laravel)

When you modify files in `./apps/api`:

1. **Controllers** - Changes reflected immediately on next request
2. **Routes** - Auto-reloaded by Laravel's development server
3. **Models** - Changes picked up on next use
4. **Config files** - Auto-reloaded

**Example:**
```bash
# Make a change to a controller
nano ./apps/api/app/Http/Controllers/Api/AuthController.php

# Save the file, and refresh the browser
# Changes appear instantly!
```

### Web App (Next.js)

When you modify files in `./apps/web`:

1. **React Components** - Hot Module Replacement (HMR) enabled
2. **Pages** - Auto-reload with Fast Refresh
3. **Styles** - Update without full page reload
4. **Config** - Changes require page refresh

**Example:**
```bash
# Make a change to a component
nano ./apps/web/src/app/dashboard/page.tsx

# Save the file
# The app automatically reloads in your browser!
```

---

## 📁 File Structure for Hot Reload

### API Hot Reload Mount Points

```
./apps/api          → /app                      (entire app synced)
./apps/api/storage  → /app/storage              (uploaded files)
./apps/api/bootstrap → /app/bootstrap/cache     (cache directory)
```

Changes to these directories are instantly reflected:
- `app/Http/Controllers/**` ✅
- `app/Models/**` ✅
- `app/Services/**` ✅
- `app/Enums/**` ✅
- `routes/**` ✅
- `database/migrations/**` ✅

### Web App Hot Reload Mount Points

```
./apps/web/src      → /app/src                  (source code)
./apps/web/public   → /app/public               (assets)
./apps/web/*.json   → /app/*.json               (config files)
./apps/web/*.js     → /app/*.js                 (config files)
./apps/web/*.ts     → /app/*.ts                 (config files)
```

Changes to these directories trigger hot reload:
- `src/app/**/*.tsx` ✅ (components)
- `src/app/**/*.ts` ✅ (utilities)
- `src/lib/**/*.ts` ✅ (helpers)
- `public/**` ✅ (static files)

---

## ⚡ Tips for Best Experience

### API Development

1. **Changes are reflected on next request** - no page refresh needed
2. **Database migrations** - run `docker-compose exec -T api php artisan migrate` manually
3. **Cache issues** - run `docker-compose exec -T api php artisan cache:clear` if needed
4. **Route changes** - automatically picked up by development server

### Web App Development

1. **Component changes** - automatically refresh in browser (HMR)
2. **CSS/Tailwind changes** - rebuild and update automatically
3. **TypeScript errors** - shown in browser console
4. **Missing dependencies** - run `docker-compose exec web npm install`

---

## 🔍 Monitoring Changes

### View API Logs

```bash
docker logs invoiceable-api -f
```

### View Web Logs

```bash
docker logs invoiceable-web -f
```

### Check File Syncing

```bash
# Verify files are mounted correctly
docker exec invoiceable-api ls -la /app/app/Http/Controllers/Api/
docker exec invoiceable-web ls -la /app/src/
```

---

## 🛑 Stopping Development

```bash
docker-compose down
```

This will:
- Stop all containers
- Preserve volumes (database data is kept)
- Remove network connections

To completely clean up:
```bash
docker-compose down -v
```

---

## ⚙️ Configuration

Hot reloading is configured in `docker-compose.override.yml`:

```yaml
services:
  api:
    volumes:
      - ./apps/api:/app                        # Source code
      - ./apps/api/storage:/app/storage        # User uploads
      - ./apps/api/bootstrap:/app/bootstrap    # Cache

  web:
    volumes:
      - ./apps/web/src:/app/src               # React components
      - ./apps/web/public:/app/public         # Static assets
      - web_node_modules:/app/node_modules    # Dependencies (persistent)
    command: npm run dev                       # Development server
```

---

## 🚨 Common Issues

### API Changes Not Showing

**Solution:** Restart the Laravel development server:
```bash
docker-compose restart api
```

### Web App Not Updating

**Solution:** Clear browser cache or do a hard refresh (Ctrl+Shift+R):
```bash
# Or restart the web container
docker-compose restart web
```

### Port Already in Use

**Solution:** Make sure no production containers are running:
```bash
docker-compose down
./dev.sh
```

### High CPU Usage

**Solution:** Check if too many file watchers are active:
```bash
# Reduce watched files by excluding node_modules, .next, etc.
# This is already configured in the docker-compose.override.yml
```

---

## 📊 Development vs Production

| Feature | Development | Production |
|---------|-------------|-----------|
| **Hot Reload** | ✅ Enabled | ❌ Disabled |
| **Volume Mounts** | ✅ Synced | ❌ Embedded |
| **Debug Mode** | ✅ On | ❌ Off |
| **Build Optimization** | ⚡ Fast | 🚀 Optimized |
| **File Watching** | ✅ Active | ❌ Inactive |
| **Performance** | 📊 Debug | 🎯 Maximum |

---

## 🎯 Workflow

### Typical Development Session

```bash
# 1. Start development environment
./dev.sh

# 2. Open browser
# http://localhost:3000 (Web app)
# http://localhost:8000/api/v1 (API)

# 3. Make changes to code
# Edit ./apps/api/app/Http/Controllers/Api/AuthController.php
# Or edit ./apps/web/src/app/dashboard/page.tsx

# 4. Changes appear automatically
# No restart needed!

# 5. When done, stop services
docker-compose down
```

---

## ✨ What's Hot Reloading Good For

- ✅ Rapid development iteration
- ✅ Instant feedback on changes
- ✅ No wait for container restarts
- ✅ Natural developer workflow
- ✅ Debugging with breakpoints
- ✅ Testing different approaches quickly

---

**Happy developing! 🚀**
