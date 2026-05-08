<?php
/**
 * Application Configuration
 */

// Database Configuration
define('DB_HOST', $_ENV['DB_HOST'] ?? 'db');
define('DB_USER', $_ENV['DB_USER'] ?? 'root');
define('DB_PASS', $_ENV['DB_PASS'] ?? 'root_password');
define('DB_NAME', $_ENV['DB_NAME'] ?? 'crud_app');
define('DB_PORT', $_ENV['DB_PORT'] ?? 3306);

// Application Configuration
define('APP_URL', 'http://localhost:8080');
define('APP_TITLE', 'User Management CRUD');
define('APP_ENV', $_ENV['APP_ENV'] ?? 'development');

// Session Configuration
define('SESSION_LIFETIME', 3600); // 1 hour

// Error Reporting (disable in production)
if (APP_ENV === 'development') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
}
