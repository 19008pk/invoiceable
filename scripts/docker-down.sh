#!/bin/bash

set -e

echo "Stopping and removing Docker containers..."

# Check if any containers are running
if docker-compose ps | grep -q "Up"; then
    docker-compose down
    echo "✓ Containers stopped and removed"
else
    echo "✓ No containers running"
fi
