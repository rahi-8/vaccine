<?php
// config.php - Database Configuration ONLY (No Session)

// Database configuration
$servername = "localhost";
$username = "root";  // Change as per your setup
$password = "";      // Change as per your setup  
$dbname = "vaccine_registration";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set
$conn->set_charset("utf8");

// No session_start() here - sessions should be started in individual files
?>