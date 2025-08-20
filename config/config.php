<?php
// Database Configuration
define('DB_PATH', dirname(dirname(__FILE__)) . '/data/');
define('USERS_DIR', DB_PATH . 'users/');

// Application Configuration
define('SITE_NAME', 'AI-Med');
define('SITE_URL', 'http://localhost/health-tech');

define('UPLOAD_DIR', dirname(dirname(__FILE__)) . '/uploads/');

// Create users directory if it doesn't exist
if (!file_exists(USERS_DIR)) {
    mkdir(USERS_DIR, 0777, true);
}

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include helper functions
require_once dirname(__FILE__) . '/../includes/functions.php';

// Set default timezone
date_default_timezone_set('Asia/Riyadh');

// Set character encoding
header('Content-Type: text/html; charset=utf-8');
?>
