#!/bin/sh
set -e

if [ -n "$MYSQLHOST" ] || [ -n "$DB_HOST" ]; then
  DB_HOST="${MYSQLHOST:-${DB_HOST:-mysql}}"
  DB_PORT="${MYSQLPORT:-${DB_PORT:-3306}}"
  DB_NAME="${MYSQLDATABASE:-${DB_NAME:-car_rental}}"
  DB_USER="${MYSQLUSER:-${DB_USER:-root}}"
  DB_PASSWORD="${MYSQLPASSWORD:-${DB_PASSWORD:-}}"

  echo "Waiting for MySQL..."
  i=0
  while ! mysqladmin ping -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" ${DB_PASSWORD:+-p"$DB_PASSWORD"} --silent; do
    i=$((i + 1))
    if [ "$i" -ge 60 ]; then
      echo "MySQL did not become ready in time."
      exit 1
    fi
    sleep 2
  done

  echo "Initializing database..."
  mysql -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" ${DB_PASSWORD:+-p"$DB_PASSWORD"} < /var/www/html/database/schema.sql
fi

exec "$@"
