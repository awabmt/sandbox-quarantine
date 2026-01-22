#!/bin/bash

echo "🚀 MERP Docker Quick Start"
echo "=========================="
echo ""

# Check if Docker is running
if ! docker info > /dev/null 2>&1; then
    echo "❌ Error: Docker is not running"
    echo "Please start Docker Desktop and try again"
    exit 1
fi

echo "✅ Docker is running"
echo ""

# Check if docker-compose.yml exists
if [ ! -f "docker-compose.yml" ]; then
    echo "❌ Error: docker-compose.yml not found"
    echo "Please run this script from the project root directory"
    exit 1
fi

echo "📦 Building and starting containers..."
echo "This may take 5-10 minutes on first run"
echo ""

docker-compose up --build -d

echo ""
echo "⏳ Waiting for services to be ready..."
sleep 10

# Check if containers are running
if docker ps | grep -q "merp_app"; then
    echo ""
    echo "✅ MERP Application is ready!"
    echo ""
    echo "🌐 Access the application at:"
    echo "   http://localhost:8000"
    echo ""
    echo "📊 View logs:"
    echo "   docker-compose logs -f"
    echo ""
    echo "🛑 Stop containers:"
    echo "   docker-compose down"
    echo ""
else
    echo ""
    echo "❌ Error: Containers failed to start"
    echo "Check logs with: docker-compose logs"
    exit 1
fi
