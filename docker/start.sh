#!/bin/sh
# Start-up for the Docker image: listen on Railway's PORT, create the
# tables on first run, then start Apache in the foreground.
set -e
PORT="${PORT:-8080}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf

# Pass Railway's variables to PHP running inside Apache
for v in MYSQLHOST MYSQLPORT MYSQLDATABASE MYSQLUSER MYSQLPASSWORD MYSQL_DATABASE MYSQL_ROOT_PASSWORD \
         DB_HOST DB_PORT DB_NAME DB_USER DB_PASS BASE_URL APP_URL RAILWAY_PUBLIC_DOMAIN SHOW_ERRORS DEMO_LOGINS; do
  eval "val=\${$v:-}"
  if [ -n "$val" ]; then
    echo "PassEnv $v" >> /etc/apache2/conf-enabled/eventhub-env.conf
  fi
done

if [ "${RESET_DB:-}" = "1" ]; then
  php /var/www/html/database/init_db.php --force || true
else
  php /var/www/html/database/init_db.php || true
fi

exec apache2-foreground
