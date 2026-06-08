#!/bin/bash

set -e

echo "================================"
echo "Invoiceable Docker Setup"
echo "================================"

# Colors
GREEN='\033[0;32m'
BLUE='\033[0;34m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Check if api.laravel is in hosts file
if ! grep -q "api.laravel" /etc/hosts 2>/dev/null; then
    echo -e "${YELLOW}⚠ api.laravel not found in hosts file${NC}"
    echo -e "${BLUE}Run this to add it:${NC}"
    echo -e "${YELLOW}sudo bash scripts/setup-hosts.sh${NC}"
    echo ""
fi

echo -e "${BLUE}Step 1: Building Docker images...${NC}"
docker-compose build

echo -e "${BLUE}Step 2: Starting services...${NC}"
docker-compose up -d

echo -e "${BLUE}Step 3: Waiting for services to be healthy...${NC}"
sleep 10

echo -e "${BLUE}Step 4: Setting up Laravel application...${NC}"
docker-compose exec -T app composer install
docker-compose exec -T app php artisan key:generate
docker-compose exec -T app php artisan migrate --force

echo -e "${BLUE}Step 5: Creating initial tenant...${NC}"
docker-compose exec -T app php artisan tenant:create "Demo Company" --slug=demo --domain=demo.localhost || true

echo -e "${GREEN}✓ Setup complete!${NC}"
echo ""
echo "================================"
echo "Available Services:"
echo "================================"
echo -e "${GREEN}API:${NC} http://api.laravel"
echo -e "${GREEN}API (Direct):${NC} http://localhost:8000"
echo -e "${GREEN}pgAdmin:${NC} http://localhost:5050"
echo -e "${GREEN}  Email: admin@invoiceable.local"
echo -e "${GREEN}  Password: admin"
echo ""
echo "Database Connection:"
echo -e "${GREEN}Host:${NC} localhost"
echo -e "${GREEN}Port:${NC} 5432"
echo -e "${GREEN}Database:${NC} invoiceable"
echo -e "${GREEN}User:${NC} invoiceable"
echo -e "${GREEN}Password:${NC} invoiceable"
echo ""
echo "Useful Commands:"
echo "  View logs: docker-compose logs -f app"
echo "  Run migrations: docker-compose exec app php artisan migrate"
echo "  Create tenant: docker-compose exec app php artisan tenant:create 'Name' --slug=slug --domain=domain.local"
echo "  Run tests: docker-compose exec app php artisan test"
echo "  Shell: docker-compose exec app bash"
