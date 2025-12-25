<?php
// Create MySQL database connection for MediTrack using mysqli

// Database credentials
$servername = "localhost";
$username = "root";
$password = "";
$database = "meditrack";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to utf8mb4
$conn->set_charset("utf8mb4");

// Optional: Set timezone
date_default_timezone_set('UTC');

?>
