#!/usr/bin/env bash
set -e

cd /app

if [ ! -f .env ]; then
  cp .env.example .env
  sed -i 's/^APP_ENV=.*/APP_ENV=production/' .env
  sed -i 's/^APP_DEBUG=.*/APP_DEBUG=false/' .env
fi

if [ -z "${APP_KEY}" ] && ! grep -q "^APP_KEY=base64:" .env; then
  php artisan key:generate --force
fi

export DB_CONNECTION="${DB_CONNECTION:-sqlite}"

if [ "${DB_CONNECTION}" = "sqlite" ]; then
  DB_FILE="${DB_DATABASE:-/app/database/database.sqlite}"
  mkdir -p "$(dirname "$DB_FILE")"
  if [ ! -f "$DB_FILE" ]; then
    touch "$DB_FILE"
    php artisan migrate --force --seed
  else
    php artisan migrate --force
  fi
else
  php artisan migrate --force
fi

php artisan storage:link 2>/dev/null || true
php artisan view:clear

exec php artisan serve --host=0.0.0.0 --port="${PORT:-7860}"
