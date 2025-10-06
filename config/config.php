<?php
// Core configuration

// Update these constants for your local MySQL environment
define('DB_HOST', '127.0.0.1');
define('DB_PORT', '3306');
define('DB_NAME', 'agrilink');
define('DB_USER', 'root');
define('DB_PASS', 'admin'); // XAMPP default is empty

// Application settings
define('APP_NAME', 'AgriLink');
// Auto-detect base URL relative to document root to ensure assets load correctly
$__docRoot = isset($_SERVER['DOCUMENT_ROOT']) ? str_replace('\\', '/', rtrim($_SERVER['DOCUMENT_ROOT'], '/')) : '';
$__projectRoot = str_replace('\\', '/', realpath(__DIR__ . '/..'));
$__baseUrl = '/agri'; // fallback
if ($__docRoot && strpos($__projectRoot, $__docRoot) === 0) {
    $__baseUrl = rtrim(str_replace($__docRoot, '', $__projectRoot), '/');
    if ($__baseUrl === '') { $__baseUrl = '/'; }
}
define('BASE_URL', $__baseUrl);

// File uploads
define('UPLOAD_DIR', __DIR__ . '/../uploads');
define('UPLOAD_URL', BASE_URL . '/uploads');

// Email configuration
define('SMTP_HOST', 'smtp.gmail.com'); // Change to your SMTP host
define('SMTP_PORT', 587); // 587 for TLS, 465 for SSL
define('SMTP_USERNAME', 'your-email@gmail.com'); // Your email
define('SMTP_PASSWORD', 'your-app-password'); // App password for Gmail
define('FROM_EMAIL', 'noreply@agrilink.com');
define('FROM_NAME', 'AgriLink');

// Security
define('CSRF_TOKEN_KEY', 'agrilink_csrf');

// Error reporting (development)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
?>


