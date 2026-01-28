#!/bin/sh
set -e

# Install composer deps if vendor missing
if [ ! -d vendor ] || [ ! -f vendor/autoload.php ]; then
  composer install --no-interaction --prefer-dist
fi

# Copy env if missing
if [ ! -f .env ]; then
  cp .env.example .env
  php artisan key:generate || true
fi

# Wait for MySQL if configured via docker-compose
if [ "$DB_HOST" != "" ]; then
  echo "Waiting for DB ($DB_HOST:${DB_PORT:-3306})..."
  COUNTER=0
  # try nc (netcat); ensure Dockerfile installs netcat-openbsd
  while ! nc -z $DB_HOST ${DB_PORT:-3306}; do
    COUNTER=$((COUNTER+1))
    echo "  still waiting for DB... ($COUNTER)"
    if [ $COUNTER -gt 30 ]; then
      echo "Timed out waiting for DB after $COUNTER seconds"
      break
    fi
    sleep 1
  done
  echo "DB check finished (attempts=$COUNTER)"
fi

# Run migrations and seeders (idempotent)
php artisan migrate --force || true
php artisan db:seed --force || true

# Create storage symlink for public uploads
php artisan storage:link || true

# Start the built-in server for demo/presentation
php artisan serve --host=0.0.0.0 --port=8000
