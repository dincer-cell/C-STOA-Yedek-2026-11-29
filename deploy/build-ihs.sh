#!/usr/bin/env bash
# IHS (SSH yok) için FTP ile yüklenecek paketi üretir:
#   dist/stoatravel-ihs-<sürüm>.zip
#     stoa-app/   → FTP kökündeki stoa-app klasörüne (web kökünün dışı)
#     httpdocs/   → httpdocs klasörüne (veya önizleme için subdomains/yeni/httpdocs)
set -euo pipefail
cd "$(dirname "$0")/.."
VERSION="${1:-$(date +%Y%m%d-%H%M)}"
BUILD="$(mktemp -d)"
APP="$BUILD/stoa-app"
WEB="$BUILD/httpdocs"
mkdir -p "$APP" "$WEB" dist

git ls-files -z --cached --others --exclude-standard \
  | grep -zvE '^(public/|tests/|deploy/|dist/|\.github/|node_modules/|database/database\.sqlite)' \
  | xargs -0 -I{} cp --parents {} "$APP/"

(cd "$APP" && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-scripts -q)
# Kaynak (git) kurulumlarında gelen gereksiz dosyaları temizle
find "$APP/vendor" -name .git -type d -prune -exec rm -rf {} +
find "$APP/vendor" -mindepth 3 -maxdepth 3 -type d \( -name tests -o -name test_files -o -name docs -o -name .github \) -prune -exec rm -rf {} +
(cd "$APP" && php artisan package:discover -q >/dev/null 2>&1 || true)
rm -f "$APP/bootstrap/cache/"*.php
for f in "$APP"/bootstrap/cache; do touch "$f/.gitignore"; done
mkdir -p "$APP"/storage/{app/public,framework/{cache/data,sessions,views},logs}
cp deploy/ihs/.env.example "$APP/.env.example"

php artisan filament:assets -q
# Web kökü: public/ içeriği + IHS'ye uygun index.php ve .htaccess
cp -r public/. "$WEB/"
rm -f "$WEB/hot" "$WEB/storage"
cp deploy/ihs/index.php "$WEB/index.php"
cp deploy/ihs/.htaccess "$WEB/.htaccess"
mkdir -p "$WEB/uploads/media"

OUT="dist/stoatravel-ihs-$VERSION.zip"
rm -f "$OUT"
(cd "$BUILD" && zip -qr "$OLDPWD/$OUT" stoa-app httpdocs)
rm -rf "$BUILD"
echo "$OUT ($(du -h "$OUT" | cut -f1))"
