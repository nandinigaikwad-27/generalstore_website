<?php
// Database settings are read from environment variables, so the same code
// works on your laptop (XAMPP) and on a cloud database such as AWS RDS for MySQL.
// If a variable is not set, the local defaults below are used.
$host     = getenv('DB_HOST') ?: 'localhost';
$dbname   = getenv('DB_NAME') ?: 'general_store';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASS') ?: '';
$port     = (int) (getenv('DB_PORT') ?: 3306);

// Create connection
$conn = new mysqli($host, $username, $password, $dbname, $port);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
