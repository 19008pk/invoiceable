# 🐧 WSL2 Setup Guide for Invoiceable

This guide covers Docker setup specifically for Windows Subsystem for Linux 2 (WSL2).

## ✅ Prerequisites

You're already using WSL2! Make sure you have:
- WSL2 installed and set as default
- Docker Desktop with WSL2 backend enabled
- Sufficient disk space in WSL2 (at least 5GB free)

## 🚀 Quick Start for WSL2

### Option 1: Use localhost:8000 (Quickest - No hosts file needed)

```bash
cd invoiceable

# Build and start
make build
make up

# Access at:
# http://localhost:8000
```

This is the fastest way to get up and running. No hosts file modifications needed!

### Option 2: Use api.laravel (Requires Windows hosts file change)

WSL2 uses the Windows hosts file, not the Linux one. To use `api.laravel`:

1. **Open Windows Notepad as Administrator**
   - Right-click Notepad
   - Select "Run as administrator"

2. **Open the Windows hosts file**
   - Go to: File → Open
   - Navigate to: `C:\Windows\System32\drivers\etc\`
   - Change file filter from "Text Documents" to "All Files"
   - Open `hosts`

3. **Add the entry**
   - Add this line at the end:
     ```
     127.0.0.1 api.laravel
     ```
   - Save and close

4. **Run setup**
   ```bash
   cd invoiceable
   make setup
   ```

5. **Access at:**
   - `http://api.laravel`
   - `http://localhost:5050` (pgAdmin)

## 🐳 WSL2 Docker Tips

### Check Docker is Running

```bash
docker ps

# If not running, start Docker Desktop from Windows
```

### View Docker Resources Usage

```bash
docker stats
```

### Access WSL2 from Windows

From PowerShell, navigate to your WSL2 files:
```powershell
wsl ls ~/workspace/invoiceable
```

Or open in Explorer:
```powershell
explorer.exe \\wsl$\Ubuntu\home\$env:USERNAME\workspace\invoiceable
```

### Docker Desktop WSL2 Integration

Make sure in Docker Desktop settings:
- Enable WSL2 backend
- Enable your WSL2 distro in resources

## 🔧 WSL2 Specific Troubleshooting

### Docker commands not found

Ensure Docker Desktop is running on Windows, then:
```bash
# Restart Docker service
wsl --shutdown
# Restart Docker Desktop
```

### Port conflicts

WSL2 shares ports with Windows. If port 80 is in use:

Edit `docker-compose.yml` and change:
```yaml
ports:
  - "8080:80"  # Use 8080 instead of 80
```

Then access: `http://localhost:8080`

### Storage space issues

Check WSL2 disk usage:
```bash
df -h

# Clean up Docker
make clean-all
docker system prune -a
```

### Database connection timeout

Sometimes WSL2 docker networking is slow. Try:
```bash
make down
make up --build
```

## 📁 File Locations

### WSL2 Home Directory
```bash
# In WSL2:
~/workspace/invoiceable

# From Windows Explorer:
\\wsl$\Ubuntu\home\<username>\workspace\invoiceable

# From PowerShell:
wsl cat ~/workspace/invoiceable/README.md
```

### Docker Files Location

All Docker files are in your WSL2 home directory:
- `Dockerfile`
- `docker-compose.yml`
- `docker/nginx/`
- `scripts/`

## 🚀 Recommended WSL2 Setup

1. **Install Windows Terminal** (Microsoft Store)
   - Better than cmd.exe or PowerShell
   - Supports WSL2 tabs

2. **Open WSL2 in Terminal**
   - New Tab → Ubuntu (or your WSL2 distro)

3. **Navigate to project**
   ```bash
   cd ~/workspace/invoiceable
   make setup
   ```

4. **Keep Terminal open** for logs
   ```bash
   make logs
   ```

5. **In another Terminal tab**
   ```bash
   make shell
   # Start coding!
   ```

## 🌐 Accessing Services from Windows

Services running in WSL2 Docker are accessible from Windows:

```
From WSL2:        From Windows:
localhost:8000    localhost:8000
localhost:5050    localhost:5050
localhost:5432    localhost:5432
localhost:6379    localhost:6379
```

## 💡 WSL2 Best Practices

### 1. Keep Project in WSL2 Home Directory
```bash
# ✅ Good (in WSL2 filesystem)
~/workspace/invoiceable

# ❌ Avoid (in Windows filesystem from WSL2)
/mnt/c/Users/YourName/Projects/invoiceable
```

Performance is much better in the WSL2 filesystem!

### 2. Use WSL2's Built-in Tools

```bash
# ✅ Use WSL2 git
git clone <url>

# ✅ Use WSL2 docker
docker ps

# Don't mix with Windows tools
```

### 3. Resource Limits

Edit `~/.wslconfig` on Windows to set limits:
```ini
[wsl2]
memory=4GB
processors=4
swap=2GB
```

### 4. Shutdown WSL2 Properly

```bash
# When done for the day
wsl --shutdown

# This saves resources and is safer than just closing the terminal
```

## 🔄 Updating WSL2

Periodically update WSL2:
```powershell
# In PowerShell as Administrator
wsl --update
```

## 📚 More Resources

- [WSL2 Documentation](https://learn.microsoft.com/en-us/windows/wsl/)
- [Docker Desktop WSL2 Backend](https://docs.docker.com/desktop/windows/wsl/)
- [Windows Terminal](https://learn.microsoft.com/en-us/windows/terminal/)

## ✅ WSL2 Quick Checklist

- [ ] WSL2 installed and default
- [ ] Docker Desktop running with WSL2 backend
- [ ] Project cloned in WSL2 home directory
- [ ] Hosts file updated (if using api.laravel)
- [ ] `make setup` runs successfully
- [ ] Can access `http://localhost:8000` (or `http://api.laravel`)
- [ ] All 5 Docker services running (`make ps`)

---

**Your WSL2 setup is ready!** 🎉

Use `make setup` to start, then `http://localhost:8000` to access the API.
