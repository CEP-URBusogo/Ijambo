<?php
// Secure Database Configuration
// Move this file outside the web root in production

// Database configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', getenv('DB_PASSWORD') ?: ''); // Use environment variable in production
define('DB_NAME', 'cep_comments');

// Security settings
define('CSRF_TOKEN_NAME', 'csrf_token');
define('SESSION_TIMEOUT', 3600); // 1 hour

// Site configuration
define('SITE_NAME', 'CEP UR Busogo Campus');
define('SITE_URL', 'http://localhost/viscode');
define('ADMIN_EMAIL', 'admin@cepurbusogo.rw');

// Error reporting (disable in production)
if (getenv('ENVIRONMENT') !== 'production') {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>
