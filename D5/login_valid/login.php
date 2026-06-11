<?php
/**
 * Simple Authentication Script
 * Validates a username and password against hardcoded values.
 */

session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded dummy user credentials for demonstration
    $valid_username = "admin";
    $valid_password = "1234";
    
    // Check if the inputs match the valid credentials
    if ($username === $valid_username && $password === $valid_password) {
        // Authentication successful, store username in session
        $_SESSION['username'] = $username;

        // Check if the user previously saved a theme preference in a cookie
        if (isset($_COOKIE['theme'])) {
            // Restore theme to session so the app applies it immediately
            $_SESSION['theme'] = $_COOKIE['theme'];
        }

        // Redirect user to the dashboard/index page
        header("Location: index.php");
        exit(); // Always exit after a header redirect
    } else {
        echo "Invalid credentials!";
    }
}
?>

<!-- HTML Login Form -->
<form method="POST">
    Username: <input type="text" name="username"><br>
    Password: <input type="password" name="password"><br>
    <button type="submit">Login</button>
</form>