<?php
// === config.php ===
// Database connection, session handling, and CSRF token setup

// Show errors while developing (turn off in production)
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// ---- Database connection ----
$DB_HOST = 'localhost';
$DB_USER = 'root';       // XAMPP default user
$DB_PASS = '';           // XAMPP default password (empty unless you set one)
$DB_NAME = 'blog';

$mysqli = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($mysqli->connect_errno) {
    die('DB Connection failed: ' . $mysqli->connect_error);
}

// ---- Secure session cookies ----
session_set_cookie_params([
    'lifetime' => 0,          // session cookie only
    'path' => '/',
    'domain' => '',
    'secure' => false,        // change to true if you use HTTPS
    'httponly' => true,
    'samesite' => 'Lax'
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ---- CSRF token ----
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}