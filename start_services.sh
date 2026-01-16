#!/bin/bash
# Script to start XAMPP services

echo "Starting XAMPP Services..."
echo "=========================="

# Check if running as root or with sudo
if [ "$EUID" -ne 0 ]; then 
    echo "⚠️  This script needs root privileges to start XAMPP services."
    echo "Please run: sudo /Applications/XAMPP/xamppfiles/xampp start"
    echo ""
    echo "Or start services manually from XAMPP Control Panel:"
    echo "1. Open XAMPP Control Panel"
    echo "2. Click 'Start' for Apache"
    echo "3. Click 'Start' for MySQL"
    exit 1
fi

# Start XAMPP services
/Applications/XAMPP/xamppfiles/xampp start

echo ""
echo "✅ Services started!"
echo ""
echo "Test your application at:"
echo "  - Main App: http://localhost/VaarahiMatrimony/matrimony/"
echo "  - Admin Panel: http://localhost/VaarahiMatrimony/matrimony/adminPanel/"
echo "  - DB Test: http://localhost/VaarahiMatrimony/test_db_connection.php"
