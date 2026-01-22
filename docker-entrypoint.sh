#!/bin/bash
set -e

echo "🚀 Starting MERP Laravel Application..."

# Wait for database to be ready
echo "⏳ Waiting for PostgreSQL..."
until pg_isready -h db -U merp_user -d merp_db; do
  sleep 2
done
echo "✅ PostgreSQL is ready!"

# Install dependencies if vendor directory doesn't exist
if [ ! -d "vendor" ]; then
    echo "📦 Installing Composer dependencies..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

# Copy .env file if it doesn't exist
if [ ! -f ".env" ]; then
    echo "📝 Creating .env file..."
    cp .env.example .env
    php artisan key:generate
fi

# Update .env with Docker database credentials
echo "🔧 Configuring database connection..."
sed -i 's/DB_CONNECTION=.*/DB_CONNECTION=pgsql/' .env
sed -i 's/DB_HOST=.*/DB_HOST=db/' .env
sed -i 's/DB_PORT=.*/DB_PORT=5432/' .env
sed -i 's/DB_DATABASE=.*/DB_DATABASE=merp_db/' .env
sed -i 's/DB_USERNAME=.*/DB_USERNAME=merp_user/' .env
sed -i 's/DB_PASSWORD=.*/DB_PASSWORD=Mehad@19922010/' .env

# Clear caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Run migrations
echo "🗄️  Running migrations..."
php artisan migrate --force

# Set permissions
echo "🔐 Setting permissions..."
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache
chmod -R 775 /var/www/html/storage
chmod -R 775 /var/www/html/bootstrap/cache

echo "✅ MERP Application is ready!"
echo "🌐 Access the application at: http://localhost:8000"

# Execute the main command
exec "$@"
