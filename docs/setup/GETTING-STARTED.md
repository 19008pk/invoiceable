# 🚀 Getting Started with Invoiceable

Welcome to the Invoiceable project! Follow these steps to get up and running in minutes.

## 📋 Prerequisites (5 minutes)

Before starting, ensure you have installed:

### macOS
```bash
# Install Docker Desktop
brew install --cask docker

# Verify installation
docker --version
docker-compose --version
```

### Windows
1. Download [Docker Desktop for Windows](https://www.docker.com/products/docker-desktop)
2. Install and enable WSL2 backend
3. Restart your computer
4. Open PowerShell and verify:
   ```powershell
   docker --version
   docker-compose --version
   ```

### Linux
```bash
# Install Docker
curl -fsSL https://get.docker.com -o get-docker.sh
sudo sh get-docker.sh

# Add user to docker group
sudo usermod -aG docker $USER
newgrp docker

# Verify installation
docker --version
docker-compose --version
```

## 🎯 Quick Start (3 steps, ~5 minutes)

### Step 1: Clone Repository
```bash
git clone <repository-url> invoiceable
cd invoiceable
```

### Step 2: Setup Hosts File

#### macOS/Linux
```bash
# Setup hosts file and DNS
sudo bash scripts/setup-hosts.sh
```

#### Windows
```powershell
# Run Command Prompt as Administrator, then:
scripts\setup-hosts.bat
```

### Step 3: Start Docker
```bash
# Build and start everything
make setup

# This takes 2-3 minutes on first run
```

## ✅ Verify Setup

Open your browser and visit:
```
http://api.laravel
```

You should see the Laravel welcome page! ✨

## 📍 Access Your Services

| Service | URL | Login |
|---------|-----|-------|
| **API** | http://api.laravel | No login needed |
| **Database Admin** | http://localhost:5050 | admin@invoiceable.local / admin |

## 🛠️ Common Commands

```bash
# View logs
make logs

# Enter app shell
make shell

# Run tests
make test

# See all commands
make help
```

## 🎓 Next Steps

1. **Read the docs**: [DOCKER-README.md](DOCKER-README.md)
2. **Check the API**: Visit http://api.laravel
3. **Explore database**: Go to http://localhost:5050
4. **Read requirements**: See [FRD.md](00-FRD.md)
5. **Start coding!**

## ⚠️ Issues?

### `api.laravel` not found?
```bash
# Ensure hosts file was updated
cat /etc/hosts | grep api.laravel  # macOS/Linux
type C:\Windows\System32\drivers\etc\hosts | findstr api.laravel  # Windows

# If not found, manually add:
# 127.0.0.1 api.laravel

# Then flush DNS:
# macOS: sudo dscacheutil -flushcache
# Linux: sudo systemctl restart systemd-resolved
# Windows: ipconfig /flushdns
```

### Containers won't start?
```bash
# Check logs
make logs

# Rebuild and restart
make clean
make setup
```

### Port already in use?
Another service is using ports 80, 5432, or 6379. [See full troubleshooting guide](DOCKER-README.md#troubleshooting)

## 📚 Full Documentation

For detailed information, see:
- [DOCKER-README.md](DOCKER-README.md) - Complete setup guide
- [DOCKER-QUICK-REF.md](DOCKER-QUICK-REF.md) - Command reference
- [DOCKER.md](DOCKER.md) - Advanced configuration

---

**All set!** You're now ready to contribute to Invoiceable. 🎉
