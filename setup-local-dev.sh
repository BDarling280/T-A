#!/bin/bash

# Time and Attendance Tracker - Local Development Setup Script
# This script sets up the local development environment

set -e

echo "=================================="
echo "T-A Local Development Setup"
echo "=================================="
echo ""

# Color codes for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Check if PHP is installed
if ! command -v php &> /dev/null; then
    echo -e "${RED}Error: PHP is not installed${NC}"
    echo "Please install PHP 7.4 or higher"
    exit 1
fi

echo -e "${GREEN}✓ PHP found:$(NC} $(php --version | head -n 1)"

# Check if MariaDB/MySQL is installed
if command -v mariadb &> /dev/null; then
    DB_CMD="mariadb"
    echo -e "${GREEN}✓ MariaDB found${NC}"
elif command -v mysql &> /dev/null; then
    DB_CMD="mysql"
    echo -e "${GREEN}✓ MySQL found${NC}"
else
    echo -e "${RED}Error: MariaDB/MySQL is not installed${NC}"
    echo "Please install MariaDB or MySQL"
    exit 1
fi

echo ""
echo "Setting up database..."

# Database configuration
DB_NAME="attendance_tracker"
DB_USER="attendance_user"
DB_PASS="attendance_pass"
DB_HOST="localhost"

# Create database and user
echo "Creating database and user..."
$DB_CMD -u root -p <<EOF
CREATE DATABASE IF NOT EXISTS $DB_NAME;
CREATE USER IF NOT EXISTS '$DB_USER'@'$DB_HOST' IDENTIFIED BY '$DB_PASS';
GRANT ALL PRIVILEGES ON $DB_NAME.* TO '$DB_USER'@'$DB_HOST';
FLUSH PRIVILEGES;
EOF

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Database and user created${NC}"
else
    echo -e "${RED}Failed to create database. Please check your MySQL root password${NC}"
    exit 1
fi

# Import schema
echo "Importing database schema..."
$DB_CMD -u $DB_USER -p$DB_PASS $DB_NAME < database/schema.sql

if [ $? -eq 0 ]; then
    echo -e "${GREEN}✓ Schema imported successfully${NC}"
else
    echo -e "${RED}Failed to import schema${NC}"
    exit 1
fi

# Update config.php with database credentials
echo "Updating config.php..."
cat > config/config.php <<'CONFIGEOF'
<?php
/**
 * Configuration File
 *
 * This file contains all configuration settings for the Time and Attendance Issue Tracker
 */

// Error reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('America/New_York'); // Change to your timezone

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'attendance_tracker');
define('DB_USER', 'attendance_user');
define('DB_PASS', 'attendance_pass');
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Time and Attendance Issue Tracker');
define('APP_VERSION', '1.0.0');

// Session Settings
define('SESSION_NAME', 'T_A_SESSION');
define('SESSION_LIFETIME', 3600); // 1 hour in seconds

// Pagination
define('RECORDS_PER_PAGE', 25);

// File Upload Settings (for future enhancements)
define('MAX_FILE_SIZE', 5242880); // 5MB in bytes
define('ALLOWED_FILE_TYPES', 'pdf,doc,docx,jpg,jpeg,png');

// Security Settings
define('SECURE_COOKIES', false); // Set to true if using HTTPS
define('HTTPONLY_COOKIES', true);

// Logging
define('ENABLE_LOGGING', true);
define('LOG_FILE', __DIR__ . '/../logs/app.log');
?>
CONFIGEOF

echo -e "${GREEN}✓ Configuration updated${NC}"

# Create logs directory
mkdir -p logs
chmod 755 logs

echo ""
echo -e "${GREEN}=================================="
echo "Setup Complete!"
echo "==================================${NC}"
echo ""
echo "To start the development server:"
echo ""
echo -e "  ${YELLOW}php -S localhost:8000${NC}"
echo ""
echo "Then open your browser to:"
echo ""
echo -e "  ${YELLOW}http://localhost:8000${NC}"
echo ""
echo "Database credentials:"
echo "  Database: $DB_NAME"
echo "  User: $DB_USER"
echo "  Password: $DB_PASS"
echo ""
echo "Sample data includes:"
echo "  - 10 sample employees"
echo "  - Test supervisor login (if applicable)"
echo ""
