#!/usr/bin/env bash
# Vercel build: pre-render every root PHP page to static HTML in public/.
set -euo pipefail
cd "$(dirname "$0")/.."

if ! command -v php >/dev/null; then
  # Vercel's build image is Amazon Linux 2023.
  dnf install -y -q php8.4-cli || dnf install -y -q php8.3-cli || dnf install -y -q php-cli
fi
php -v | head -1

rm -rf public
mkdir public
cp -R assets fonts styles.css *.html public/

for file in *.php; do
  page="${file%.php}"
  php scripts/render.php "$page" > "public/$page.html"
  echo "rendered /$page"
done
