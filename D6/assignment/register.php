<?php
/**
 * Assignment: Secure Registration Script
 * Hashes passwords and saves user profiles using Prepared Statements.
 */

// Include the external database connection script
include 'connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $number   = $_POST['number'];
    
    // SECURITY: Hash the password before storing it.
    // PASSWORD_DEFAULT uses the bcrypt algorithm by default.
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 

    // Prepare an insert statement securely
    $stmt = $conn->prepare("INSERT INTO users (username, email, number, password) VALUES (?, ?, ?, ?)");
    
    // Bind all 4 parameters as strings ("ssss")
    $stmt->bind_param("ssss", $username, $email, $number, $password);

    // Execute the insertion
    if ($stmt->execute()) {
        // Registration successful, send them to login page
        header("Location: login.php");
    } else {
        echo "Error: " . $stmt->error;
    }
}
?>

<h2>Register</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    Mobile Number: <input type="text" name="number" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    <button type="submit">Register</button>
</form>