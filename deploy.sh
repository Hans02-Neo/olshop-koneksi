#!/bin/bash
set -e

echo "Deploying application..."

# Put the application into maintenance mode
(php artisan down) || true

# Install dependencies based on lock file
composer install --no-interaction --prefer-dist --optimize-autoloader --no-dev

# Run database migrations
php artisan migrate --force

# Clear and cache routes, config, and views
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

# Restart queue workers (if using queue daemon like Supervisor)
php artisan queue:restart || true

# Bring the application out of maintenance mode
php artisan up

echo "Deployment finished successfully!"
