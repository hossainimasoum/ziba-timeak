#!/usr/bin/env bash
# One-command deployment script for Alwaysdata Free Hosting (SSH)
# Run inside your Alwaysdata SSH session:
#   bash <(curl -fsSL https://raw.githubusercontent.com/hossainimasoum/ziba-timeak/main/deploy-alwaysdata.sh)

set -e

APP_DIR="$HOME/zibatime"

if [ ! -d "$APP_DIR/.git" ]; then
  git clone https://github.com/hossainimasoum/ziba-timeak.git "$APP_DIR"
else
  cd "$APP_DIR"
  git pull origin main
fi

cd "$APP_DIR"

php -d memory_limit=512M "$(command -v composer)" install --no-dev --optimize-autoloader --no-interaction

if [ ! -f .env ]; then
  cp .env.example .env
  sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env
  sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env
  sed -i "s|^APP_URL=.*|APP_URL=https://${USER}.alwaysdata.net|" .env
  sed -i 's|^DB_CONNECTION=.*|DB_CONNECTION=sqlite|' .env
  php artisan key:generate --force
fi

if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
  php artisan migrate --force --seed
else
  php artisan migrate --force
fi

php artisan storage:link 2>/dev/null || true
chmod -R 775 storage bootstrap/cache database
php artisan config:clear
php artisan view:clear

echo ""
echo "=========================================================="
echo " ZibaTime deployed to: $APP_DIR"
echo " Next in Alwaysdata Panel -> Web -> Sites -> Edit:"
echo "   Type: PHP (8.3)"
echo "   Working directory / Public path: $APP_DIR/public"
echo " Live URL: https://${USER}.alwaysdata.net"
echo "=========================================================="
