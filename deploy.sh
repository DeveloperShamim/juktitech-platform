#!/bin/bash
# One-off deploy helper for juktitech.com. Phases: backup, deploy, cleanup.
set -u
D="$(cd "$(dirname "$0")" && pwd)"
ROOT="$HOME/domains/juktitech.com/public_html"
PHASE="${1:-}"
MARK="$D/.done-$PHASE"
if [ -e "$MARK" ]; then echo "phase $PHASE already ran"; exit 0; fi
touch "$MARK"
cd "$ROOT" || { echo "no root"; exit 1; }

PHP=""
for c in php /opt/alt/php84/usr/bin/php /opt/alt/php83/usr/bin/php /usr/local/bin/php; do
  if command -v "$c" >/dev/null 2>&1 && "$c" -r 'exit(version_compare(PHP_VERSION,"8.3.0",">=")?0:1);' 2>/dev/null; then PHP="$c"; break; fi
done
echo "php: ${PHP:-none} $( [ -n "$PHP" ] && $PHP -r 'echo PHP_VERSION;')"
[ -z "$PHP" ] && { echo "no php 8.3+"; php -v; exit 1; }

envget() { "$PHP" -r 'require "project/vendor/autoload.php"; $e = Dotenv\Dotenv::createArrayBacked("project")->load(); echo $e[$argv[1]] ?? "";' "$1"; }

case "$PHASE" in
backup)
  TS=$(date +%Y%m%d-%H%M)
  mkdir -p "$HOME/backups"
  tar czf "$HOME/backups/juktitech-files-$TS.tar.gz" \
    --exclude=./vantor --exclude=./ghorerbazar --exclude=./news --exclude=./vantor-ecommerce-pro \
    --exclude=./project_old --exclude=./project/vendor --exclude="./jt_deploy*" . \
    && echo "files backup ok" || echo "FILES BACKUP FAILED"
  CONN=$(envget DB_CONNECTION); echo "db connection: $CONN"
  if [ "$CONN" = "mysql" ] || [ "$CONN" = "mariadb" ]; then
    PORT=$(envget DB_PORT); [ -z "$PORT" ] && PORT=3306
    MYSQL_PWD="$(envget DB_PASSWORD)" mysqldump --no-tablespaces --single-transaction \
      -h "$(envget DB_HOST)" -P "$PORT" -u "$(envget DB_USERNAME)" "$(envget DB_DATABASE)" \
      | gzip > "$HOME/backups/juktitech-db-$TS.sql.gz"
    [ "${PIPESTATUS[0]}" = "0" ] && echo "db backup ok" || echo "DB BACKUP FAILED"
  elif [ "$CONN" = "sqlite" ]; then
    DB=$(envget DB_DATABASE); [ -z "$DB" ] && DB=project/database/database.sqlite
    cp "$DB" "$HOME/backups/juktitech-db-$TS.sqlite" && echo "db backup ok" || echo "DB BACKUP FAILED"
  fi
  ls -la "$HOME/backups"
  cd project && "$PHP" artisan migrate:status 2>&1 | tail -15
  ;;
deploy)
  cd project
  "$PHP" artisan down --retry=30 2>&1
  cd "$ROOT"
  tar xzf "$D/bundle.tar.gz" -C . && echo "files ok" || echo "FILES FAILED"
  cd project
  "$PHP" artisan migrate --force 2>&1
  "$PHP" artisan optimize:clear 2>&1
  "$PHP" artisan up 2>&1
  "$PHP" artisan migrate:status 2>&1 | tail -4
  ;;
cleanup)
  rm -rf "$D" && echo "cleaned"
  ;;
*) echo "unknown phase"; exit 1;;
esac
