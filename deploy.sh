
#!/bin/bash

set -Eeuo pipefail

PROJECT_DIR="/var/www/name.proeffico"
BRANCH="main"
APP_URL="http://127.0.0.1:8083"
MAX_RETRIES=30

echo "===================================="
echo " NAME.PROEFFICCO DOCKER DEPLOYMENT"
echo "===================================="

cd "$PROJECT_DIR"

# Check required tools
for cmd in git docker curl; do
    if ! command -v "$cmd" >/dev/null 2>&1; then
        echo "ERROR: $cmd is not installed."
        exit 1
    fi
done

# Check configuration
for file in Dockerfile docker-compose.yml .env database/init.sql; do
    if [ ! -f "$file" ]; then
        echo "ERROR: Missing $file"
        exit 1
    fi
done

# Pull latest GitHub code
echo "Fetching latest GitHub code..."

git fetch origin "$BRANCH"
git pull --ff-only origin "$BRANCH"

# Validate Compose configuration
echo "Validating Docker configuration..."
docker compose config -q

# Build application
echo "Building PHP application..."
docker compose build app

# Start containers
echo "Starting application and database..."
docker compose up -d --remove-orphans

# Wait for application
echo "Checking application..."

for ((i=1; i<=MAX_RETRIES; i++)); do
    if curl -fsS "$APP_URL" >/dev/null 2>&1; then
        echo "Application is responding!"
        break
    fi

    if [ "$i" -eq "$MAX_RETRIES" ]; then
        echo "ERROR: Application health check failed."
        docker compose ps
        docker compose logs --tail=100
        exit 1
    fi

    echo "Waiting... ($i/$MAX_RETRIES)"
    sleep 2
done

echo "===================================="
echo " DEPLOYMENT SUCCESSFUL"
echo "===================================="

docker compose ps

echo "Application: $APP_URL"
