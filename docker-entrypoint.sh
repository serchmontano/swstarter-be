#!/bin/bash
set -e

echo "🚀 Starting SWStarter Backend..."

# Wait for MySQL to be ready (using PHP instead of mysqladmin)
echo "⏳ Waiting for MySQL..."
until php -r "new PDO('mysql:host=mysql;port=3306', 'root', 'root');" 2>/dev/null; do
    echo "MySQL is unavailable - sleeping"
    sleep 2
done
echo "✅ MySQL is ready!"

# Wait for Redis to be ready (using PHP instead of redis-cli)
echo "⏳ Waiting for Redis..."
until php -r "\$redis = new Redis(); \$redis->connect('redis', 6379); \$redis->ping();" 2>/dev/null; do
    echo "Redis is unavailable - sleeping"
    sleep 2
done
echo "✅ Redis is ready!"

# Generate key if not exists
if [ ! -f ".env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
fi

if grep -q "APP_KEY=$" .env || grep -q "APP_KEY=\"\"" .env; then
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Run migrations
echo "🗄️  Running migrations..."
php artisan migrate --force

# Pre-fetch SWAPI data
echo "🌟 Syncing Star Wars data from SWAPI..."
php artisan swapi:sync --force || echo "⚠️  SWAPI sync failed, continuing..."

echo "✨ Setup complete! Starting server..."

# Run main command
exec "$@"
