#!/usr/bin/env bash
# One-command deployment script for Serv00 Free Hosting (SSH)
# Run inside your Serv00 SSH session:
#   bash <(curl -fsSL https://raw.githubusercontent.com/hossainimasoum/ziba-timeak/main/deploy-serv00.sh)

set -e

DOMAIN="${USER}.serv00.net"
WEB_ROOT="$HOME/domains/${DOMAIN}"
APP_DIR="$WEB_ROOT/app"

mkdir -p "$WEB_ROOT"

if [ ! -d "$APP_DIR/.git" ]; then
  git clone https://github.com/hossainimasoum/ziba-timeak.git "$APP_DIR"
else
  cd "$APP_DIR"
  git pull origin main
fi

cd "$APP_DIR"

PHP_BIN="$(command -v php83 || command -v php)"
COMPOSER_BIN="$(command -v composer)"

"$PHP_BIN" -d memory_limit=512M "$COMPOSER_BIN" install --no-dev --optimize-autoloader --no-interaction

if [ ! -f .env ]; then
  cp .env.example .env
  sed -i 's|^APP_ENV=.*|APP_ENV=production|' .env
  sed -i 's|^APP_DEBUG=.*|APP_DEBUG=false|' .env
  sed -i "s|^APP_URL=.*|APP_URL=https://${DOMAIN}|" .env
  sed -i 's|^DB_CONNECTION=.*|DB_CONNECTION=sqlite|' .env
  sed -i 's|^APP_DEMO_LOGIN=.*|APP_DEMO_LOGIN=false|' .env
  "$PHP_BIN" artisan key:generate --force
fi

if [ ! -f database/database.sqlite ]; then
  touch database/database.sqlite
  "$PHP_BIN" artisan migrate --force --seed
else
  "$PHP_BIN" artisan migrate --force
fi

"$PHP_BIN" artisan storage:link 2>/dev/null || true
chmod -R 775 storage bootstrap/cache database
"$PHP_BIN" artisan config:clear
"$PHP_BIN" artisan view:clear

# Point Serv00 public_html directly to Laravel's public/ directory
if [ -d "$WEB_ROOT/public_html" ] && [ ! -L "$WEB_ROOT/public_html" ]; then
  rm -rf "$WEB_ROOT/public_html"
fi
ln -sfn "$APP_DIR/public" "$WEB_ROOT/public_html"

echo ""
echo "=========================================================="
echo " ZibaTime deployed to Serv00!"
echo " Live URL (works in Iran without VPN): https://${DOMAIN}"
echo " Note: In DevilWEB -> WWW websites -> ${DOMAIN} -> Details,"
echo " ensure PHP version is set to 8.3 and Open Basedir is off."
echo "=========================================================="
