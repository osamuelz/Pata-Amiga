#!/bin/sh
set -e
mkdir -p /var/data
chown -R www-data:www-data /var/data
exec apache2-foreground
