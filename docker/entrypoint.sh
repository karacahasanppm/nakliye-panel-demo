#!/bin/sh
set -e

[ -f .env ] || cp .env.example .env
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force

# İlk açılışta veritabanını oluştur ve demo verisini yükle
if [ ! -f database/database.sqlite ]; then
    touch database/database.sqlite
    php artisan migrate --force --seed
fi

exec php artisan serve --host=0.0.0.0 --port=8000
