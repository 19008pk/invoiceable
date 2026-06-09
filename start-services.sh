#!/bin/bash
# Helper script to start Invoiceable services without docker-compose recreation issues

set -e

echo "🚀 Starting Invoiceable Services..."
echo "===================================="

# Get list of containers that should be running
CONTAINERS=(
  "invoiceable-mysql"
  "invoiceable-redis"
  "invoiceable-api"
  "invoiceable-phpmyadmin"
  "invoiceable-web"
)

# Start each container
for container in "${CONTAINERS[@]}"; do
  if docker ps -a --format '{{.Names}}' | grep -q "^${container}$"; then
    status=$(docker ps --format '{{.Names}}\t{{.Status}}' | grep "^${container}" | awk '{print $2}')

    if [[ $status == Up* ]]; then
      echo "✅ $container is already running"
    else
      echo "🔄 Starting $container..."
      docker start "$container"
    fi
  else
    echo "⚠️  $container does not exist"
  fi
done

# Wait for services to be healthy
echo ""
echo "⏳ Waiting for services to be healthy..."
sleep 8

# Check health status
echo ""
echo "📊 Service Status:"
echo "=================="
docker ps --format '{{.Names}}\t{{.Status}}' | grep invoiceable

# Clear Laravel caches
echo ""
echo "🧹 Clearing Laravel caches..."
docker-compose exec -T api php artisan route:clear 2>/dev/null || true
docker-compose exec -T api php artisan config:clear 2>/dev/null || true

# Test endpoints
echo ""
echo "✅ Testing endpoints..."
if curl -s http://localhost:8000/api/v1/health | grep -q "status"; then
  echo "✅ API is responding"
else
  echo "⚠️  API not ready yet"
fi

if curl -s http://localhost:3000 | grep -q "Invoiceable"; then
  echo "✅ Web app is responding"
else
  echo "⚠️  Web app not ready yet"
fi

echo ""
echo "🎉 Services are ready!"
echo ""
echo "📱 Access Points:"
echo "  • Web:      http://localhost:3000"
echo "  • API:      http://localhost:8000/api/v1/health"
echo "  • Database: http://localhost:8080 (phpMyAdmin)"
