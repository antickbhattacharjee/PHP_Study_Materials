<?php
/**
 * Assignment: Shared Database Connection
 * Included by other assignment files to connect to the 'user_db' database.
 */

$host = "localhost";
$user = "root";
$password = "";
$database = "user_db"; // Using a different database for this assignment

// Create the connection
$conn = new mysqli($host, $user, $password, $database);

// Terminate script and throw error if connection fails
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>