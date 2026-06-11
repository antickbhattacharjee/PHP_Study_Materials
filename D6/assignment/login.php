<?php
/**
 * Assignment: Secure Login Script
 * Validates user credentials against the database using Prepared Statements.
 */

session_start();

// Include the external database connection script
include 'connect.php'; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // 1. Prepare Statement: Query user by username securely
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();

    // 2. Fetch Result
    $result = $stmt->get_result();
    $user   = $result->fetch_assoc();

    // 3. Verify Password
    // password_verify checks if the plaintext password matches the hashed password in the DB
    if ($user && password_verify($password, $user['password'])) {
        // Correct credentials -> Create session and redirect
        $_SESSION['username'] = $user['username'];
        header("Location: index.php");
    } else {
        // Failed credentials
        echo "Invalid username or password.";
    }
}
?>

<h2>Login</h2>
<form method="POST">
    Username: <input type="text" name="username" required><br><br>
    Password: <input type="password" name="password" required><br><br>
    
    <button type="submit" style="background-color:rgb(18, 197, 78); color: white; border: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; cursor: pointer;">Login</button>
    <a href="register.php" style="background-color:rgb(19, 130, 194); color: white; border: none; padding: 9px 10px; border-radius: 4px; font-weight: bold; cursor: pointer; text-decoration:none;">Register</a>
</form>