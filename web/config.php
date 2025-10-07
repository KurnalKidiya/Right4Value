<?php
// config.php - Database connection details

$servername = "localhost"; // Usually 'localhost' for local development
$username = "root";      // Default XAMPP username
$password = "";          // Default XAMPP password (empty)
$dbname = "car_dealership_db"; // The database you created

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>