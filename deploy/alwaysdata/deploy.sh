#!/usr/bin/env bash
#
# Deploy / update IndoApps-Presentasi di alwaysdata.
#
# Pemakaian pertama:
#   APP_URL="https://<akun>.alwaysdata.net" bash deploy/alwaysdata/deploy.sh
#
# Update berikutnya (tanpa APP_URL, .env sudah ada):
#   bash ~/www/indoapps/deploy/alwaysdata/deploy.sh
#
# Skrip ini TIDAK menyentuh .env yang sudah ada, tidak menjalankan migrasi,
# dan tidak mengubah data apa pun. Aset frontend sudah ikut di repository
# (public/build) sehingga server tidak perlu Node.js.

set -euo pipefail

APP_DIR="${APP_DIR:-$HOME/www/indoapps}"
BRANCH="${BRANCH:-main}"
PHP_BIN="${PHP_BIN:-php}"

cd "$APP_DIR"

echo "==> 1/6 Menyiapkan direktori runtime"
mkdir -p \
    storage/app/private \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    bootstrap/cache

echo "==> 2/6 Mengambil kode terbaru dari origin/$BRANCH"
git fetch origin "$BRANCH"
git reset --hard "origin/$BRANCH"

echo "==> 3/6 Memasang dependensi produksi (tanpa dev)"
composer install \
    --no-dev \
    --prefer-dist \
    --optimize-autoloader \
    --no-interaction \
    --no-progress

echo "==> 4/6 Menyiapkan .env produksi"
if [ ! -f .env ]; then
    cp .env.production.example .env

    if [ -n "${APP_URL:-}" ]; then
        # Ganti baris APP_URL tanpa menyentuh nilai lain.
        sed -i "s|^APP_URL=.*|APP_URL=${APP_URL}|" .env
    fi

    "$PHP_BIN" artisan key:generate --force
    echo "    .env dibuat. APP_KEY baru dibuat di server."
else
    echo "    .env sudah ada, dibiarkan apa adanya."
fi

echo "==> 5/6 Memperbarui cache produksi"
"$PHP_BIN" artisan optimize:clear
"$PHP_BIN" artisan optimize

echo "==> 6/6 Memastikan izin tulis runtime"
chmod -R u+rwX storage bootstrap/cache

echo
echo "Selesai. Cek: $("$PHP_BIN" artisan --version)"
echo "Langkah berikutnya: pastikan root site di panel alwaysdata menunjuk ke:"
echo "  $APP_DIR/public"
