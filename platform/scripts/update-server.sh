#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if command -v docker >/dev/null 2>&1; then
  :
else
  echo "ERROR: Docker is not installed."
  exit 1
fi

if docker compose version >/dev/null 2>&1; then
  COMPOSE_CMD="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
  COMPOSE_CMD="docker-compose"
else
  echo "ERROR: Docker Compose is not available."
  exit 1
fi

echo "Using compose command: $COMPOSE_CMD"

if [[ ! -f ".env" ]]; then
  echo "ERROR: .env not found. Run setup-server.sh first."
  exit 1
fi

if [[ "${ENABLE_EDGE:-0}" == "1" ]]; then
  export COMPOSE_PROFILES=edge
  echo "Edge profile enabled (Caddy SSL/reverse proxy will run)."
fi

echo "Pulling latest code from git..."
git pull --ff-only

echo "Rebuilding and starting containers..."
$COMPOSE_CMD up -d --build

echo "Installing/refreshing PHP dependencies in app container..."
$COMPOSE_CMD exec app composer install --no-interaction --prefer-dist --no-progress

echo "Running migrations..."
$COMPOSE_CMD exec app php artisan migrate --force

echo "Refreshing Laravel caches..."
$COMPOSE_CMD exec app php artisan optimize:clear
$COMPOSE_CMD exec app php artisan config:cache
$COMPOSE_CMD exec app php artisan route:cache
$COMPOSE_CMD exec app php artisan view:cache

echo
echo "Update complete."
$COMPOSE_CMD ps
