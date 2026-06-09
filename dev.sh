#!/bin/bash
# Development startup script with hot reloading enabled
# All changes to source code will be reflected instantly

set -e

echo "🚀 Starting Invoiceable in DEVELOPMENT MODE"
echo "=============================================="
echo ""
echo "🔥 HOT RELOADING ENABLED"
echo "   • API changes will reload automatically"
echo "   • Web app changes will refresh instantly"
echo ""

# Color codes
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Start MySQL first
echo -e "${BLUE}📦 Starting MySQL...${NC}"
docker-compose up -d mysql
sleep 5

# Start Redis
echo -e "${BLUE}📦 Starting Redis...${NC}"
docker-compose up -d redis
sleep 3

# Start PhpMyAdmin
echo -e "${BLUE}📦 Starting PhpMyAdmin...${NC}"
docker-compose up -d phpmyadmin
sleep 3

# Start API with hot reload
echo -e "${BLUE}🔥 Starting API with hot reload...${NC}"
docker-compose up -d api
sleep 8

# Start Web with hot reload
echo -e "${BLUE}🔥 Starting Web app with hot reload...${NC}"
docker-compose up -d web
sleep 5

# Wait for services to be healthy
echo ""
echo -e "${BLUE}⏳ Waiting for services to be healthy...${NC}"
sleep 8

# Display status
echo ""
echo -e "${GREEN}✅ Services are running!${NC}"
echo ""
echo "📊 Service Status:"
docker ps --format '{{.Names}}\t{{.Status}}' | grep invoiceable | sed 's/^/   /'

# Test endpoints
echo ""
echo -e "${BLUE}🧪 Testing endpoints...${NC}"

if curl -s http://localhost:8000/api/v1/health | grep -q "status"; then
  echo -e "${GREEN}✅ API is responding${NC}"
fi

if curl -s http://localhost:3000 | grep -q "Invoiceable"; then
  echo -e "${GREEN}✅ Web app is responding${NC}"
fi

echo ""
echo -e "${GREEN}╔════════════════════════════════════════╗${NC}"
echo -e "${GREEN}║  🎉 Development Environment Ready!    ║${NC}"
echo -e "${GREEN}║  🔥 Hot Reloading is Enabled          ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo "📱 Access Points:"
echo "   🌐 Web App:      ${BLUE}http://localhost:3000${NC}"
echo "   📡 API:          ${BLUE}http://localhost:8000/api/v1${NC}"
echo "   🗄️  Database:     ${BLUE}http://localhost:8080${NC}"
echo ""
echo "📝 How to use:"
echo "   1. Edit files in ./apps/api or ./apps/web"
echo "   2. Changes will appear automatically"
echo "   3. No need to restart containers!"
echo ""
echo "🛑 To stop:"
echo "   docker-compose down"
echo ""
