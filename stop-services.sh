#!/bin/bash
# Helper script to stop Invoiceable services

echo "🛑 Stopping Invoiceable Services..."
echo "===================================="

CONTAINERS=(
  "invoiceable-mysql"
  "invoiceable-redis"
  "invoiceable-api"
  "invoiceable-phpmyadmin"
  "invoiceable-web"
)

for container in "${CONTAINERS[@]}"; do
  if docker ps --format '{{.Names}}' | grep -q "^${container}$"; then
    echo "Stopping $container..."
    docker stop "$container" 2>/dev/null || true
  fi
done

echo ""
echo "✅ All services stopped"
