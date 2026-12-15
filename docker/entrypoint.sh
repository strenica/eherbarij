#!/bin/sh
set -e

echo "Čakam, da bo baza na ${DB_HOST:-db}:${DB_PORT:-5432} pripravljena ..."
tries=0
until php -r "exit(@fsockopen(getenv('DB_HOST') ?: 'db', (int) (getenv('DB_PORT') ?: 5432)) ? 0 : 1);"; do
    tries=$((tries + 1))
    if [ "$tries" -ge 30 ]; then
        echo "Baza ni dosegljiva, ustavljam." >&2
        exit 1
    fi
    sleep 2
done

php artisan migrate --force --no-interaction
php artisan db:seed --force --no-interaction || echo "Podatki so že vneseni."

exec "$@"
