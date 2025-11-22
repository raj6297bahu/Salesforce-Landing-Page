#!/bin/bash

# Website Server Startup Script
# This script starts the PHP development server for the website

echo "🚀 Starting SGPA & Associates Website Server..."
echo ""

# Navigate to project directory
cd "$(dirname "$0")"

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo "❌ Error: PHP is not installed or not in PATH"
    echo "Please install PHP first: brew install php"
    exit 1
fi

# Check if MySQL is running
if ! mysqladmin ping -u root --silent 2>/dev/null; then
    echo "⚠️  Warning: MySQL might not be running"
    echo "Starting MySQL service..."
    brew services start mysql 2>/dev/null || echo "Please start MySQL manually"
    sleep 2
fi

# Set permissions
chmod -R 775 storage/uploads 2>/dev/null || mkdir -p storage/uploads && chmod -R 775 storage/uploads

# Check if port 8000 is already in use
if lsof -Pi :8000 -sTCP:LISTEN -t >/dev/null 2>&1 ; then
    echo "⚠️  Port 8000 is already in use. Stopping existing server..."
    lsof -ti:8000 | xargs kill -9 2>/dev/null
    sleep 1
fi

# Start the PHP server
echo "✅ Starting PHP development server on http://127.0.0.1:8000"
echo ""
echo "📱 Your website is now live at:"
echo "   👉 http://127.0.0.1:8000"
echo ""
echo "📄 Available pages:"
echo "   • Home:      http://127.0.0.1:8000/"
echo "   • About:     http://127.0.0.1:8000/about"
echo "   • Services:  http://127.0.0.1:8000/services"
echo "   • Gallery:   http://127.0.0.1:8000/gallery"
echo "   • Contact:   http://127.0.0.1:8000/contact"
echo "   • Career:    http://127.0.0.1:8000/career"
echo ""
echo "🔐 Admin Panel: http://127.0.0.1:8000/admin/login"
echo "   Email: admin@example.com"
echo "   Password: admin123"
echo ""
echo "Press Ctrl+C to stop the server"
echo ""

php -S 127.0.0.1:8000 -t public

