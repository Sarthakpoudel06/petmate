<?php
// Database configuration
$servername = "localhost";
$username = "root"; // Your MySQL username (default is root for XAMPP)
$password = "";     // Your MySQL password (default is empty for XAMPP)
$dbname = "petmate";

// Create and check the connection
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Database Connection Failed: " . $conn->connect_error);
}
?>