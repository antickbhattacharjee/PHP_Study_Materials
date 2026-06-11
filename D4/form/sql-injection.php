<?php
/**
 * Basic SQL Injection Prevention Example
 * Note: Modern applications should use Prepared Statements (PDO or mysqli stmt) instead.
 */

// Connect to a MySQL database (example credentials)
$conn = new mysqli("localhost", "root", "", "test_db");

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // mysqli_real_escape_string() escapes special characters in a string 
    // to prevent malicious SQL commands from altering the query logic.
    $name = mysqli_real_escape_string($conn, $_POST["name"]);
    
    // Construct the query
    $query = "INSERT INTO users (name) VALUES ('$name')";
    
    // Execute the query
    mysqli_query($conn, $query);
    
    echo "User Registered!";
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    <button type="submit">Submit</button>
</form>
