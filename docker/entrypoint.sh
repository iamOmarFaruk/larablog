#!/bin/sh
set -e

echo "🚀 Starting Laravel Blog Application..."

# Wait for database to be ready
echo "⏳ Waiting for database connection..."
while ! php artisan migrate:status > /dev/null 2>&1; do
    echo "Database not ready, waiting..."
    sleep 2
done

echo "✅ Database connected!"

# Run migrations
echo "📦 Running database migrations..."
php artisan migrate --force

# Clear and cache configurations
echo "🔧 Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Create storage link if not exists
php artisan storage:link 2>/dev/null || true

# Set permissions
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache

echo "✨ Application ready!"

# Start supervisor
exec /usr/bin/supervisord -c /etc/supervisor/conf.d/supervisord.conf
