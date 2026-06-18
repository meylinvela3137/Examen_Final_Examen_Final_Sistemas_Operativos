#!/bin/bash
cd /home/meylinvelasquez/examen_velasquez || exit 1

set -a
source .env
set +a

BACKUP_DIR="/home/meylinvelasquez/examen_velasquez/backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
FILENAME="$BACKUP_DIR/backup_$TIMESTAMP.sql"

mkdir -p "$BACKUP_DIR"

docker compose exec -T db mysqldump -u"$DB_USER" -p"$DB_PASS" "$DB_NAME" > "$FILENAME"

find "$BACKUP_DIR" -type f -name "*.sql" -mtime +7 -delete

echo "Backup finalizado: $FILENAME"
