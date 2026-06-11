<?php
/**
 * Dynamic Theme Switcher using Cookies
 * Saves the user's preferred theme in a cookie and applies it.
 */

// Check if the user clicked a theme link (GET request)
if (isset($_GET["theme"])) {
    $theme = $_GET["theme"];
    // Set a cookie named 'theme' to expire in 5 seconds for demonstration purposes
    // (Normally you would set it for months, e.g., time() + 86400 * 30)
    setcookie("theme", $theme, time() + 5, "/"); 
    
    // Redirect to the same page to remove the ?theme parameter from URL and reload cookie
    header("Location: " . $_SERVER['PHP_SELF']); 
    exit; // Stop script execution
}

// Retrieve the theme from the cookie. If it doesn't exist, default to 'light'
$theme = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dark Mode Toggle</title>
    <style>
        /* Dynamically inject CSS based on the PHP $theme variable */
        body {
            background-color: <?php echo ($theme == "dark") ? "#333" : "#fff"; ?>;
            color: <?php echo ($theme == "dark") ? "#fff" : "#000"; ?>;
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 20px;
        }
        a {
            text-decoration: none;
            color: <?php echo ($theme == "dark") ? "#ff0" : "#00f"; ?>;
            font-weight: bold;
            margin: 10px;
        }
    </style>
</head>
<body>
    <h1>Dark Mode Toggle</h1>
    <!-- Clicking these links triggers the GET request block at the top -->
    <a href="?theme=dark">Dark Mode</a> | <a href="?theme=light">Light Mode</a>
</body>
</html>