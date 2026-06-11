<?php
/**
 * Database Delete Example
 * Demonstrates removing a specific record from the database.
 */

// Establish database connection
$conn = new mysqli("localhost", "root", "", "mydb");

// Define the DELETE SQL query
// WARNING: Always include a WHERE clause. A DELETE without WHERE will wipe the entire table!
$sql = "DELETE FROM users WHERE username = 'Sandipan'";

// Execute the query and check the result
if ($conn->query($sql) === TRUE) {
    echo "Record deleted successfully!";
} else {
    echo "Error deleting record: " . $conn->error;
}

// Close the connection
$conn->close();
?>
