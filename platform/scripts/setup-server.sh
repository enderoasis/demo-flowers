#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if command -v docker >/dev/null 2>&1; then
  :
else
  echo "ERROR: Docker is not installed."
  echo "Install Docker first, then run this script again."
  exit 1
fi

if docker compose version >/dev/null 2>&1; then
  COMPOSE_CMD="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
  COMPOSE_CMD="docker-compose"
else
  echo "ERROR: Docker Compose is not available."
  echo "Install Docker Compose plugin or docker-compose."
  exit 1
fi

echo "Using compose command: $COMPOSE_CMD"

if [[ ! -f ".env" ]]; then
  echo ".env not found. Creating from .env.example..."
  cp .env.example .env
  echo "Created .env. Please review it after setup."
fi

if [[ "${ENABLE_EDGE:-0}" == "1" ]]; then
  export COMPOSE_PROFILES=edge
  echo "Edge profile enabled (Caddy SSL/reverse proxy will start)."
fi

echo "Building and starting containers..."
$COMPOSE_CMD up -d --build

echo "Installing PHP dependencies in app container (has required PHP extensions)..."
$COMPOSE_CMD exec app composer install --no-interaction --prefer-dist --no-progress

APP_KEY_VALUE="$(grep -E '^APP_KEY=' .env | cut -d'=' -f2- || true)"
if [[ -z "${APP_KEY_VALUE}" ]]; then
  echo "Generating APP_KEY..."
  $COMPOSE_CMD exec app php artisan key:generate
else
  echo "APP_KEY already set. Skipping key generation."
fi

echo "Running migrations..."
$COMPOSE_CMD exec app php artisan migrate --force

echo "Clearing and warming caches..."
$COMPOSE_CMD exec app php artisan optimize:clear
$COMPOSE_CMD exec app php artisan config:cache
$COMPOSE_CMD exec app php artisan route:cache
$COMPOSE_CMD exec app php artisan view:cache

echo
echo "Setup complete."
echo "Container status:"
$COMPOSE_CMD ps
echo
if [[ "${ENABLE_EDGE:-0}" == "1" ]]; then
  echo "Edge mode: app available through Caddy on ports 80/443."
  echo "Direct app port is still available on 8080."
else
  echo "App should be available on port 8080."
  echo "Enable edge mode with: ENABLE_EDGE=1 ./scripts/setup-server.sh"
fi
