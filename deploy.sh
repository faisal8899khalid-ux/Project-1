#!/bin/bash

# Deployment script for Laravel Housekeeping System
# This script prepares the application for production deployment

echo "🚀 Starting deployment preparation..."

# Check if .env exists, if not copy from .env.example
if [ ! -f .env ]; then
    echo "📋 Creating .env file from .env.example..."
    cp .env.example .env
fi

# Install PHP dependencies
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

# Install Node.js dependencies and build assets
echo "🔨 Installing Node.js dependencies and building assets..."
npm install
npm run build

# Generate application key if not set
echo "🔑 Generating application key..."
php artisan key:generate --force

# Clear and cache configuration
echo "🧹 Clearing and caching configuration..."
php artisan config:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Run database migrations
echo "🗄️ Running database migrations..."
php artisan migrate --force

# Seed database with demo data (optional)
echo "🌱 Seeding database with demo data..."
php artisan db:seed --force

# Set proper permissions
echo "🔐 Setting proper permissions..."
chmod -R 755 storage
chmod -R 755 bootstrap/cache

echo "✅ Deployment preparation complete!"
echo "🌐 Your application is ready for production!"

