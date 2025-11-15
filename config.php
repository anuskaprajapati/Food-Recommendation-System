<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'whisperbite');
define('DB_USER', 'root');
define('DB_PASS', '');

// Khalti Configuration
define('KHALTI_PUBLIC_KEY', 'test_public_key_your_key_here');
define('KHALTI_SECRET_KEY', 'test_secret_key_your_key_here');
define('KHALTI_BASE_URL', 'https://khalti.com/api/v2/');

// For production, use:
// define('KHALTI_PUBLIC_KEY', 'live_public_key_your_key_here');
// define('KHALTI_SECRET_KEY', 'live_secret_key_your_key_here');
// Create database connection
try {
    $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("ERROR: Could not connect. " . $e->getMessage());
}
?>