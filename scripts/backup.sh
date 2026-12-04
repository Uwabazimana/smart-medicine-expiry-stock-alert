#!/bin/bash

BACKUP_DIR="$HOME/medicine-system/backups"
DATE=$(date +%Y-%m-%d_%H-%M-%S)
BACKUP_FILE="$BACKUP_DIR/medicine_db_$DATE.sql"

mkdir -p "$BACKUP_DIR"

sudo mysqldump medicine_db > "$BACKUP_FILE"

if [ $? -eq 0 ]; then
    echo "=================================="
    echo " DATABASE BACKUP SUCCESSFUL"
    echo "=================================="
    echo "Backup saved at: $BACKUP_FILE"
else
    echo "ERROR: Database backup failed!"
    exit 1
fi
