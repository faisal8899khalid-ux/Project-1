#!/usr/bin/env bash
set -e

# Ensure APP_KEY is present (required in production)
if [ -z "$APP_KEY" ]; then
  echo "[warning] APP_KEY is not set. Please configure APP_KEY in your environment for Laravel to run in production." >&2
fi

# Laravel storage link (ignore if already exists)
php artisan storage:link || true

# Cache config/routes/views for performance
php artisan config:cache || true
php artisan route:cache || true
php artisan view:cache || true
php artisan event:cache || true

# Run database migrations (safe to run repeatedly)
php artisan migrate --force --no-interaction || true

# Finally, start Apache
exec "$@"
