<?php
/**
 * Time and Attendance Issue Tracker - Configuration File
 *
 * IMPORTANT: Update these settings for your environment
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'attendance_tracker');
define('DB_USER', 'root');  // Change this to your MySQL username
define('DB_PASS', '');      // Change this to your MySQL password
define('DB_CHARSET', 'utf8mb4');

// Application Settings
define('APP_NAME', 'Time and Attendance Issue Tracker');
define('APP_VERSION', '1.0.0');

// Session Configuration
define('SESSION_NAME', 'attendance_tracker_session');
define('SESSION_LIFETIME', 3600); // 1 hour in seconds

// Timezone
date_default_timezone_set('America/New_York'); // Change to your timezone

// Error Reporting (set to 0 in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Paths
define('BASE_PATH', dirname(__DIR__));
define('INCLUDES_PATH', BASE_PATH . '/includes');
define('PAGES_PATH', BASE_PATH . '/pages');
define('ASSETS_PATH', BASE_PATH . '/assets');
