<?php
// Start session for login system
session_start();

// Database connection details
$host = "127.0.0.1";   // localhost
$user = "root";        // default user
$pass = "";            // default password is empty in XAMPP
$db   = "blog";        // the database we created

// Create connection
$mysqli = new mysqli($host, $user, $pass, $db);

// Check connection
if ($mysqli->connect_error) {
    die("Database connection failed: " . $mysqli->connect_error);
}
?>