<?php
// Database configuration
$host = 'localhost';
$dbname = 'system';
$username = 'root';
$password = '';

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    error_log("Database connection failed: " . $conn->connect_error);
    die(json_encode([
        'success' => false,
        'message' => 'Database connection failed. Please check your configuration.'
    ]));
}

// Set charset to utf8mb4 for better emoji and international character support
$conn->set_charset("utf8mb4");

// Enable error reporting for mysqli
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
