<?php
// config.php - Database connection file

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "lumiana_hotel";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8 (أفضل دعم عربي)
$conn->set_charset("utf8mb4");

// Start session safely
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>