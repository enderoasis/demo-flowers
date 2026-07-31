#!/usr/bin/env bash

set -euo pipefail

ROOT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT_DIR"

if docker compose version >/dev/null 2>&1; then
  COMPOSE_CMD="docker compose"
elif command -v docker-compose >/dev/null 2>&1; then
  COMPOSE_CMD="docker-compose"
else
  echo "ERROR: Docker Compose is not available."
  exit 1
fi

BACKUP_DIR="${BACKUP_DIR:-$ROOT_DIR/backups}"
RETENTION_DAYS="${BACKUP_RETENTION_DAYS:-14}"
TS="$(date +%Y%m%d_%H%M%S)"

mkdir -p "$BACKUP_DIR"

SQL_FILE="$BACKUP_DIR/db_${TS}.sql.gz"
FILES_FILE="$BACKUP_DIR/files_${TS}.tar.gz"

echo "Creating database backup: $SQL_FILE"
$COMPOSE_CMD exec -T mysql sh -lc 'mysqldump -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$MYSQL_DATABASE"' | gzip > "$SQL_FILE"

echo "Creating file backup: $FILES_FILE"
tar -czf "$FILES_FILE" storage .env docker/caddy/Caddyfile scripts

echo "Pruning backups older than ${RETENTION_DAYS} days..."
find "$BACKUP_DIR" -type f -name '*.gz' -mtime +"$RETENTION_DAYS" -delete

echo "Backup complete."
echo " - DB: $SQL_FILE"
echo " - Files: $FILES_FILE"
echo "NOTE: Product/branding media URLs point to Cloudinary. Keep CLOUDINARY_* in .env when restoring;"
echo "      Docker volumes alone do not hold uploaded images."
