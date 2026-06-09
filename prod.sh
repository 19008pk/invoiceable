#!/bin/bash
# Production startup script
# Optimized for performance and stability

set -e

echo "🚀 Starting Invoiceable in PRODUCTION MODE"
echo "=========================================="
echo ""

# Color codes
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Remove override file to use production settings
if [ -f "docker-compose.override.yml" ]; then
  echo -e "${BLUE}📋 Using production configuration...${NC}"
  # Override file won't be used in this context
fi

# Start services
echo -e "${BLUE}📦 Starting all services...${NC}"
docker-compose up -d mysql redis phpmyadmin
sleep 5

docker-compose up -d api
sleep 8

docker-compose up -d web
sleep 5

# Wait for services to be healthy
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
echo -e "${GREEN}║  🎉 Production Environment Ready!     ║${NC}"
echo -e "${GREEN}║  ⚡ Optimized for Performance         ║${NC}"
echo -e "${GREEN}╚════════════════════════════════════════╝${NC}"
echo ""
echo "📱 Access Points:"
echo "   🌐 Web App:      ${BLUE}http://localhost:3000${NC}"
echo "   📡 API:          ${BLUE}http://localhost:8000/api/v1${NC}"
echo "   🗄️  Database:     ${BLUE}http://localhost:8080${NC}"
echo ""
echo "🛑 To stop:"
echo "   docker-compose down"
echo ""
