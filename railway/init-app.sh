#!/bin/bash
# Hentikan eksekusi jika ada error
set -e

# Jalankan migrasi database otomatis di production
php artisan migrate --force

# Optimasi cache Laravel 12
php artisan config:cache
php artisan route:cache
php artisan view:cache