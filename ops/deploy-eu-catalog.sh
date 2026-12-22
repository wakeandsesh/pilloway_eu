#!/usr/bin/env bash
set -euo pipefail
cd "$(dirname "$0")/.."
umask 077
php -d memory_limit=768M ops/import-eu-catalog.php --check
mkdir -p "$HOME/pilloway-backups"
backup="$(mktemp -d "$HOME/pilloway-backups/eu-catalog-XXXXXXXX")/before.sql"
wp db export "$backup" --single-transaction --quick
test -s "$backup"
gzip "$backup"
gzip -t "$backup.gz"
echo "Backup $backup.gz"
php -d memory_limit=768M ops/import-eu-catalog.php --apply
wp cache flush
wp litespeed-purge all
