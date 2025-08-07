<?php
// Database connection settings
$host = 'localhost';
$user = 'root';
$password = '';
$dbname = 'maidconnect';

// Create a new MySQLi connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Database connection failed: " . $conn->connect_error);
}

// Optional: Set character set to UTF-8
$conn->set_charset("utf8");

// Optional: Enable error reporting (good for debugging, disable in production)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
?>
