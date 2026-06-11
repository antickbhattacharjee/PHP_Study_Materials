<?php
/**
 * Database Connection Example
 * Establishes a connection to the MySQL database using the object-oriented mysqli approach.
 */

// Define connection parameters
$host = "localhost";
$username = "root"; // Default XAMPP/WAMP username
$password = "";     // Default XAMPP/WAMP password
$database = "my_database"; // Ensure this database exists in your MySQL server

// Create a new MySQLi connection object
$conn = new mysqli($host, $username, $password, $database);

// Check if the connection was successful
if ($conn->connect_error) {
    // die() stops script execution and prints a message
    die("Connection failed: " . $conn->connect_error);
}

// Connection successful
echo "Connected successfully!";
?>
