<?php
/**
 * Database Update Example
 * Demonstrates modifying existing records in the database.
 */

// Establish database connection
$conn = new mysqli("localhost", "root", "", "mydb");

// Define the UPDATE SQL query
// SET changes the value. WHERE specifies WHICH record(s) to change.
// WARNING: Omitting the WHERE clause will update EVERY record in the table!
$sql = "UPDATE users SET age = 30 WHERE username = 'Sandipan'";

// Execute the query and check the result
if ($conn->query($sql) === TRUE) {
    echo "Record updated successfully!";
} else {
    echo "Error updating record: " . $conn->error;
}

// Close the connection
$conn->close();
?>
