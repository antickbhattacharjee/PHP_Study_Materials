<?php
/**
 * Database Insert Example (Static Data)
 * Demonstrates inserting predefined data into a database table.
 */

// Establish database connection
$conn = new mysqli("localhost", "root", "", "mydb");

// Define the data to be inserted
$username = "Sandipan";
$email = "sandipan@example.com";
$age = 25;

// Define the INSERT SQL query
// Note: String values must be wrapped in quotes ('$username'), but integers ($age) do not require them.
$sql = "INSERT INTO users (username, email, age) VALUES ('$username', '$email', $age)";

// Execute the query and check the result
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully!";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

// Close the connection
$conn->close();
?>