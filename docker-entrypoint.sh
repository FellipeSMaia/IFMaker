#!/bin/sh
set -eu

echo "Preparando banco SQLite..."

DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"

mkdir -p "$(dirname "$DB_FILE")"
touch "$DB_FILE"

chown www-data:www-data "$DB_FILE"
chmod 664 "$DB_FILE"

chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

echo "Limpando configuração antiga..."
php artisan config:clear

echo "Executando migrations..."
php artisan migrate --force

echo "Executando seeders..."
php artisan db:seed --class=UserSeeder --force

echo "Preparando cache..."
php artisan config:cache

echo "Iniciando Apache..."
exec apache2-foreground