<?php
/**
 * Login & Theme Validation System - Main Page
 * Integrates sessions and cookies for a personalized experience.
 */

session_start();

// Determine which theme to use
// Prioritize session theme over default 'light'
$theme = isset($_SESSION['theme']) ? $_SESSION['theme'] : "light";

// If a logged-in user explicitly selects a new theme via a GET request
if (isset($_GET["theme"]) && isset($_SESSION['username'])) {
    $theme = $_GET["theme"];
    $_SESSION['theme'] = $theme; // Update session
    setcookie("theme", $theme, time() + (86400 * 30), "/"); // Persist preference in a cookie for 30 days
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Theme Selection</title>
    <style>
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

<!-- Display user greeting conditionally -->
<h2>Welcome <?php echo isset($_SESSION['username']) ? $_SESSION['username'] : "Guest"; ?>!</h2>

<!-- Theme toggle links -->
<a href="?theme=dark">Dark Mode</a> | <a href="?theme=light">Light Mode</a>

<br><br>

<!-- Display Login or Logout link based on session status -->
<?php if (isset($_SESSION['username'])): ?>
    <a href="logout.php">Logout</a>
<?php else: ?>
    <a href="login.php">Login</a>
<?php endif; ?>

</body>
</html>