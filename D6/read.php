<?php
/**
 * Database Read Example
 * Demonstrates how to fetch and display records from the database.
 */

// Establish database connection
$conn = new mysqli("localhost", "root", "", "mydb");

// Define the SELECT query to fetch all (*) columns from the 'users' table
$sql = "SELECT * FROM users";

// Execute the query and store the result set in a variable
$result = $conn->query($sql);

// Check if the result set contains at least one row
if ($result->num_rows > 0) {
    // fetch_assoc() fetches the next row as an associative array. 
    // It returns null when there are no more rows, naturally ending the while loop.
    while ($row = $result->fetch_assoc()) {
        // Output the data by accessing the associative array keys (column names)
        echo "ID: " . $row["id"] . " - Name: " . $row["username"] . " - Email: " . $row["email"] . " - Age: " . $row["age"] .  "<br>";
    }
} else {
    echo "No records found!";
}

// Close the connection
$conn->close();
?>