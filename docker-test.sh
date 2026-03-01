#!/bin/bash

# Docker Quick Start Script for Task Tracker API
# This script helps you test the Docker build locally before deploying to Dockploy

set -e

echo "=================================="
echo "Task Tracker API - Docker Builder"
echo "=================================="
echo ""

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Configuration
IMAGE_NAME="task-tracker-api"
CONTAINER_NAME="task-tracker-api-test"
PORT=${PORT:-8080}

# Function to print colored messages
print_success() {
    echo -e "${GREEN}✓ $1${NC}"
}

print_error() {
    echo -e "${RED}✗ $1${NC}"
}

print_info() {
    echo -e "${YELLOW}ℹ $1${NC}"
}

# Check if Docker is installed
if ! command -v docker &> /dev/null; then
    print_error "Docker is not installed. Please install Docker first."
    exit 1
fi

print_success "Docker is installed"

# Check if .env file exists
if [ ! -f .env ]; then
    if [ -f .env.example ]; then
        print_info "Creating .env file from .env.example..."
        cp .env.example .env
        print_success ".env file created"
    else
        print_error ".env.example not found. Cannot create .env file."
        exit 1
    fi
fi

# Stop and remove existing container if it exists
if docker ps -a --format '{{.Names}}' | grep -q "^${CONTAINER_NAME}$"; then
    print_info "Stopping and removing existing container..."
    docker stop "$CONTAINER_NAME" 2>/dev/null || true
    docker rm "$CONTAINER_NAME" 2>/dev/null || true
    print_success "Existing container removed"
fi

# Build the Docker image
print_info "Building Docker image... (this may take a few minutes)"
if docker build -t "$IMAGE_NAME" .; then
    print_success "Docker image built successfully"
else
    print_error "Failed to build Docker image"
    exit 1
fi

# Run the container
print_info "Starting container on port $PORT..."
docker run -d \
    --name "$CONTAINER_NAME" \
    -p "$PORT:80" \
    -e APP_KEY= \
    -e APP_ENV=local \
    -e APP_DEBUG=true \
    -e APP_URL="http://localhost:$PORT" \
    "$IMAGE_NAME"

print_success "Container started successfully"

# Wait for the application to be ready
print_info "Waiting for application to be ready..."
sleep 5

# Try to reach the health endpoint
MAX_RETRIES=30
RETRY_COUNT=0
while [ $RETRY_COUNT -lt $MAX_RETRIES ]; do
    if curl -s "http://localhost:$PORT/api/health" > /dev/null 2>&1; then
        print_success "Application is ready!"
        break
    fi
    RETRY_COUNT=$((RETRY_COUNT + 1))
    if [ $RETRY_COUNT -eq $MAX_RETRIES ]; then
        print_error "Application failed to start within the expected time"
        echo ""
        echo "Container logs:"
        docker logs "$CONTAINER_NAME"
        exit 1
    fi
    sleep 2
done

# Print success message
echo ""
echo "=================================="
print_success "Application is running!"
echo "=================================="
echo ""
echo "🌐 Health Check: http://localhost:$PORT/api/health"
echo "📋 API Base URL: http://localhost:$PORT/api/v1"
echo ""
echo "Useful commands:"
echo "  - View logs:        docker logs -f $CONTAINER_NAME"
echo "  - Stop container:   docker stop $CONTAINER_NAME"
echo "  - Start container:  docker start $CONTAINER_NAME"
echo "  - Remove container: docker rm -f $CONTAINER_NAME"
echo "  - Shell access:     docker exec -it $CONTAINER_NAME sh"
echo ""
print_info "Testing health endpoint..."
curl -s "http://localhost:$PORT/api/health" | jq '.' 2>/dev/null || curl -s "http://localhost:$PORT/api/health"
echo ""
echo ""
print_success "Your application is ready to deploy to Dockploy!"
echo "See DEPLOYMENT.md for deployment instructions."

