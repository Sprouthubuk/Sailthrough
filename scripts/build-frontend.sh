#!/usr/bin/env bash
# Builds the Astro site and publishes it into Laravel's /public folder.
# Run from the repository root: bash scripts/build-frontend.sh
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

# The site's public address and staging flag come from Laravel's .env unless already set.
read_env() { [ -f .env ] && grep -E "^$1=" .env | tail -n1 | cut -d= -f2- | tr -d '"' || true; }
export SITE_URL="${SITE_URL:-$(read_env APP_URL)}"
export SITE_NOINDEX="${SITE_NOINDEX:-$(read_env SITE_NOINDEX)}"

cd frontend
npm ci --no-audit --no-fund
# Town photos for the Areas page (fetched once, then reused from storage/).
node scripts/fetch-area-images.mjs || true
npm run build
cd "$ROOT"

# Clear the previous build, keeping Laravel's own files, then copy the new one in.
find public -mindepth 1 -maxdepth 1 \
  ! -name index.php ! -name .htaccess ! -name .gitignore ! -name storage \
  -exec rm -rf {} +
cp -a frontend/dist/. public/

echo "Front end published to public/ (site: ${SITE_URL:-not set}, noindex: ${SITE_NOINDEX:-false})"
