<?php
/**
 * Main Configuration File
 * Global settings and constants
 */

// Environment (production | development)
define('ENVIRONMENT', 'development');

// Site settings
define('SITE_NAME', 'منصة تطوير المواقع');
define('SITE_DESCRIPTION', 'تطوير المواقع من الفكرة إلى الواقع');
define('SITE_AUTHOR', 'Your Name');

// URL settings - Dynamic based on current host
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
define('SITE_URL', $protocol . '://' . $host);

// Directory paths
define('CONTROLLERS_PATH', BASE_PATH . '/controllers');
define('VIEWS_PATH', BASE_PATH . '/views');
define('ASSETS_PATH', BASE_PATH . '/assets');
define('PROJECTS_PATH', BASE_PATH . '/projects');

// Database settings (optional - for future use)
define('DB_HOST', 'localhost');
define('DB_NAME', 'webdev_portfolio');
define('DB_USER', 'root');
define('DB_PASS', '');

// Security
define('CSRF_TOKEN_NAME', 'csrf_token');

// Timezone
date_default_timezone_set('Africa/Cairo');

// Error handling based on environment
if (ENVIRONMENT === 'production') {
    error_reporting(0);
    ini_set('display_errors', 0);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}
