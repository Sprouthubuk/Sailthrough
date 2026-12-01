#!/usr/bin/env bash
# Laravel Forge deploy script. In Forge, set the site's deploy script to:
#   cd $FORGE_SITE_PATH && git pull origin $FORGE_SITE_BRANCH && bash deploy.sh
set -euo pipefail

PHP="${FORGE_PHP:-php}"
COMPOSER="${FORGE_COMPOSER:-composer}"

$COMPOSER install --no-dev --no-interaction --prefer-dist --optimize-autoloader

bash scripts/build-frontend.sh

$PHP artisan migrate --force
$PHP artisan config:cache
$PHP artisan route:cache
$PHP artisan view:cache

# Reload PHP so the new code is picked up.
if [ -n "${FORGE_PHP_FPM:-}" ]; then
  ( flock -w 10 9 || exit 1; sudo -S service "$FORGE_PHP_FPM" reload ) 9>/tmp/fpmlock
fi
