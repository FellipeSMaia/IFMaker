#!/bin/sh
set -eu

echo "Preparando banco SQLite..."

DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"
DB_DIR="$(dirname "$DB_FILE")"

mkdir -p "$DB_DIR"
touch "$DB_FILE"

chown -R www-data:www-data "$DB_DIR"
chmod 775 "$DB_DIR"
chown www-data:www-data "$DB_FILE"
chmod 664 "$DB_FILE"

chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

echo "Limpando configuração antiga..."
php artisan config:clear

echo "Criando link do storage..."
php artisan storage:link --force || true

echo "Executando migrations..."
php artisan migrate --force

echo "Executando seeders..."
php artisan db:seed --class=UserSeeder --force

php artisan db:seed --class=MonitorSeeder --force

php artisan db:seed --class=DadosTesteSeeder --force

echo "Preparando cache..."
php artisan config:cache

echo "Iniciando Apache..."
exec apache2-foreground
