#!/bin/bash

echo "🚀 Updating Mawared HR Attendance System to Laravel 10..."

# Remove old vendor directory and composer.lock
echo "📦 Cleaning old dependencies..."
rm -rf vendor/
rm -f composer.lock

# Install new dependencies
echo "📥 Installing updated dependencies..."
composer install --no-dev --optimize-autoloader

# Clear all caches
echo "🧹 Clearing caches..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

# Generate application key if needed
echo "🔑 Ensuring application key is set..."
php artisan key:generate --force

# Run migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# Install Passport
echo "🔐 Setting up Laravel Passport..."
php artisan passport:install --force

# Optimize for production
echo "⚡ Optimizing application..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "✅ Update completed! Your Laravel application is now running on version 10."
echo "🌐 You can start the development server with: php artisan serve"