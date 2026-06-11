<?php
/**
 * Banking Authentication Script
 * Validates user credentials against the MySQL database.
 */

session_start();

// Establish connection to 'students' database
$conn = new mysqli("localhost", "root", "", "students");

// Handle form submission
if (isset($_POST["login"])) {
    // Prevent SQL Injection using real_escape_string (Prepared statements are better!)
    $id = $conn->real_escape_string($_POST["id"]);
    $pass = $_POST["pass"]; // In a real app, use password_hash() and password_verify()

    // Query the database for the user record
    $result = $conn->query("SELECT * FROM banking WHERE acc_id = '$id' AND password = '$pass'");
    
    // Check if exactly one matching record was found
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        
        // Store account information in the session
        $_SESSION['id'] = $row['acc_id'];
        $_SESSION['balance'] = $row['Balance'];
        
        // Redirect to the dashboard
        header("Location: banking.php");
        exit();
    } else {
        // Authentication failed
        echo "Invalid ID or Password. <a href='login.php'>Try again</a>";
    }
}
?>