#!/bin/bash
set -e

echo "🚀 Starting SWStarter Backend..."

# Wait for MySQL to be ready
echo "⏳ Waiting for MySQL..."
while ! mysqladmin ping -h"mysql" --silent; do
    sleep 1
done
echo "✅ MySQL is ready!"

# Wait for Redis to be ready
echo "⏳ Waiting for Redis..."
while ! redis-cli -h redis ping > /dev/null 2>&1; do
    sleep 1
done
echo "✅ Redis is ready!"

# Generate key if not exists
if [ ! -f ".env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
fi

if grep -q "APP_KEY=$" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Run migrations
echo "🗄️  Running migrations..."
php artisan migrate --force

# Pre-fetch SWAPI data
echo "🌟 Syncing Star Wars data from SWAPI..."
php artisan swapi:sync --force

echo "✨ Setup complete! Starting server..."

# Run main command
exec "$@"
