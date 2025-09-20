<?php
// db.php - Connect to betting_marketplace database

$servername = "localhost";  // Change if using a remote server
$username   = "root";       // Your DB username
$password   = "";           // Your DB password
$database   = "betting_marketplace"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Set charset to utf8mb4 for emojis and special characters
$conn->set_charset("utf8mb4");
?>
