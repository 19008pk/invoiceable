#!/bin/bash

# Setup hosts file entry for api.laravel
# This script adds the necessary hosts file entry for local development

set -e

HOST_ENTRY="127.0.0.1 api.laravel"
HOSTS_FILE="/etc/hosts"

# Colors for output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

echo -e "${BLUE}================================${NC}"
echo -e "${BLUE}Invoiceable - Hosts File Setup${NC}"
echo -e "${BLUE}================================${NC}"
echo ""

# Check if running on supported OS
if [[ "$OSTYPE" == "msys" || "$OSTYPE" == "cygwin" ]]; then
    echo -e "${YELLOW}Windows Detected${NC}"
    echo ""
    echo "Please add the following entry to your hosts file:"
    echo -e "${BLUE}$HOST_ENTRY${NC}"
    echo ""
    echo "On Windows, the hosts file is located at:"
    echo -e "${BLUE}C:\\Windows\\System32\\drivers\\etc\\hosts${NC}"
    echo ""
    echo "Instructions:"
    echo "1. Open Notepad as Administrator"
    echo "2. Go to File > Open and navigate to: C:\\Windows\\System32\\drivers\\etc"
    echo "3. Change file filter from 'Text Documents' to 'All Files'"
    echo "4. Open 'hosts'"
    echo "5. Add this line at the end:"
    echo -e "${BLUE}   $HOST_ENTRY${NC}"
    echo "6. Save and close"
    echo ""
    exit 0
fi

# Check if entry already exists
if grep -q "api.laravel" "$HOSTS_FILE" 2>/dev/null; then
    echo -e "${GREEN}✓ Entry already exists in hosts file${NC}"
    grep "api.laravel" "$HOSTS_FILE"
    echo ""
    exit 0
fi

# Check if running as root (required for macOS/Linux)
if [[ "$EUID" -ne 0 ]]; then
    echo -e "${RED}✗ This script requires root privileges${NC}"
    echo ""
    echo "Please run with sudo:"
    echo -e "${BLUE}sudo bash scripts/setup-hosts.sh${NC}"
    echo ""
    exit 1
fi

# Add entry to hosts file
echo -e "${BLUE}Adding entry to hosts file...${NC}"
echo "$HOST_ENTRY" >> "$HOSTS_FILE"

echo -e "${GREEN}✓ Successfully added hosts entry${NC}"
echo "  Entry: $HOST_ENTRY"
echo ""

# Flush DNS cache based on OS
if [[ "$OSTYPE" == "darwin"* ]]; then
    echo -e "${BLUE}Flushing macOS DNS cache...${NC}"
    sudo dscacheutil -flushcache
    sudo killall -HUP mDNSResponder
    echo -e "${GREEN}✓ DNS cache flushed${NC}"
elif [[ "$OSTYPE" == "linux-gnu"* ]]; then
    # Check if systemd-resolved is running
    if systemctl is-active --quiet systemd-resolved; then
        echo -e "${BLUE}Flushing Linux DNS cache...${NC}"
        systemctl restart systemd-resolved
        echo -e "${GREEN}✓ DNS cache flushed${NC}"
    else
        echo -e "${YELLOW}⚠ Could not flush DNS cache (systemd-resolved not found)${NC}"
        echo "  You may need to restart your system or restart your DNS resolver"
    fi
fi

echo ""
echo -e "${GREEN}================================${NC}"
echo -e "${GREEN}Setup Complete!${NC}"
echo -e "${GREEN}================================${NC}"
echo ""
echo "You can now access the application at:"
echo -e "${BLUE}http://api.laravel${NC}"
echo ""
echo "To verify, you can ping the host:"
echo -e "${BLUE}ping api.laravel${NC}"
echo ""
