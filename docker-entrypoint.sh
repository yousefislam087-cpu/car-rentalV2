#!/bin/sh

if [ -n "$MYSQLHOST" ] || [ -n "$DB_HOST" ]; then
  DB_HOST="${MYSQLHOST:-${DB_HOST:-mysql}}"
  DB_PORT="${MYSQLPORT:-${DB_PORT:-3306}}"
  DB_NAME="${MYSQLDATABASE:-${DB_NAME:-car_rental}}"
  DB_USER="${MYSQLUSER:-${DB_USER:-root}}"
  DB_PASSWORD="${MYSQLPASSWORD:-${DB_PASSWORD:-}}"

  echo "Waiting briefly for MySQL..."
  sleep 5

  echo "Initializing database..."
  i=0
  while ! mysql --skip-ssl -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" ${DB_PASSWORD:+-p"$DB_PASSWORD"} < /var/www/html/database/schema.sql; do
    i=$((i + 1))
    if [ "$i" -ge 12 ]; then
      echo "Database initialization could not complete."
      break
    fi
    sleep 5
  done
fi

PORT="${PORT:-8080}"
sed -i "s/Listen 80/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:$PORT>/" /etc/apache2/sites-enabled/000-default.conf

exec "$@"
