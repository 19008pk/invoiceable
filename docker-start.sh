#!/bin/bash

echo "╔═════════════════════════════════════════════════════════╗"
echo "║  Starting Invoiceable with Docker                       ║"
echo "╚═════════════════════════════════════════════════════════╝"
echo ""

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    echo "❌ Docker is not installed. Please install Docker first."
    exit 1
fi

# Check if Docker Compose is installed
if ! command -v docker-compose &> /dev/null; then
    echo "❌ Docker Compose is not installed. Please install Docker Compose first."
    exit 1
fi

# Create .env.local if it doesn't exist
if [ ! -f ".env.local" ]; then
    echo "📝 Creating .env.local from .env.docker..."
    cp .env.docker .env.local
    echo "✅ .env.local created"
fi

echo ""
echo "🐳 Building and starting Docker containers..."
echo "   This may take a few minutes on first run..."
echo ""

# Build and start containers
docker-compose up --build

