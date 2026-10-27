
#!/bin/sh
set -eu

echo "DIAGNOSTICO: docker-entrypoint.sh foi iniciado."

DB_FILE="${DB_DATABASE:-/var/www/html/database/database.sqlite}"

# Garantir que o banco SQLite exista.
echo "DIAGNOSTICO: preparando banco SQLite."

mkdir -p "$(dirname "$DB_FILE")"
touch "$DB_FILE"

# Garantir permissões para o usuário do Apache.
chown www-data:www-data "$DB_FILE"
chmod 664 "$DB_FILE"
chown -R www-data:www-data \
    /var/www/html/storage \
    /var/www/html/bootstrap/cache

echo "DIAGNOSTICO: banco SQLite preparado."

# Limpar caches antigos, que podem conter a configuração MySQL.
echo "DIAGNOSTICO: limpando caches antigos."
php artisan config:clear

# Executar migrations para criar as tabelas.
echo "DIAGNOSTICO: executando migrations."
php artisan migrate --force

echo "DIAGNOSTICO: migrations concluidas."

# Gerar cache de configuração para produção.
echo "DIAGNOSTICO: executando config:cache."
php artisan config:cache

echo "DIAGNOSTICO: config:cache concluido."

# Iniciar Apache em primeiro plano.
echo "DIAGNOSTICO: iniciando Apache."
exec apache2-foreground
