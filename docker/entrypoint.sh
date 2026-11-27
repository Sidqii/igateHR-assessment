#!/bin/bash
set -e

# Ensure directories exist and have proper permissions
mkdir -p /var/www/html/storage/framework/sessions \
         /var/www/html/storage/framework/views \
         /var/www/html/storage/framework/cache \
         /var/www/html/storage/logs \
         /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage /var/www/html/bootstrap/cache

# Environment configuration
if [ ! -f /var/www/html/.env ]; then
    if [ -f /var/www/html/.env.example ]; then
        echo "Creating .env from .env.example..."
        cp /var/www/html/.env.example /var/www/html/.env
    fi
fi

# Ensure APP_KEY exists
if [ -z "$APP_KEY" ]; then
    if grep -q "^APP_KEY=$" /var/www/html/.env 2>/dev/null || ! grep -q "^APP_KEY=" /var/www/html/.env 2>/dev/null; then
        echo "Generating application key..."
        php artisan key:generate --force
    fi
fi

# Create storage symlink if not exists
if [ ! -L /var/www/html/public/storage ]; then
    echo "Linking storage..."
    php artisan storage:link --quiet || true
fi

# Optional: Run migrations if RUN_MIGRATIONS=true
if [ "$RUN_MIGRATIONS" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force --no-interaction || echo "Migration skipped or failed"
fi

# Optimization cache for production
if [ "$APP_ENV" = "production" ]; then
    echo "Optimizing application for production..."
    php artisan config:cache || true
    php artisan route:cache || true
    php artisan view:cache || true
fi

# Check container role
ROLE=${CONTAINER_ROLE:-app}

if [ "$ROLE" = "app" ]; then
    echo "Starting application server (Nginx + PHP-FPM)..."
    exec "$@"
elif [ "$ROLE" = "queue" ]; then
    echo "Starting queue worker..."
    exec php artisan queue:work --verbose --tries=3 --timeout=90
elif [ "$ROLE" = "scheduler" ]; then
    echo "Starting task scheduler loop..."
    while true; do
        php artisan schedule:run --verbose --no-interaction &
        sleep 60
    done
else
    echo "Executing command: $@"
    exec "$@"
fi
