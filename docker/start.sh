#!/bin/sh
# Container start: prepare the database, listen on the port the host gives
# us (Render sets PORT), then hand over to Apache.
set -e
php /opt/eventhub/init-db.php
PORT="${PORT:-80}"
sed -i "s/^Listen .*/Listen ${PORT}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:[0-9]*>/<VirtualHost *:${PORT}>/" /etc/apache2/sites-available/000-default.conf
exec apache2-foreground
