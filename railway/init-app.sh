#!/bin/bash
# Run migrations, link storage, and cache for production.
set -e

php artisan migrate --force

# Seed demo data on a fresh database only (guarded in DatabaseSeeder)
php artisan db:seed --force

# Link public storage (ignore error if it already exists)
php artisan storage:link || true

php artisan optimize:clear
php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache
