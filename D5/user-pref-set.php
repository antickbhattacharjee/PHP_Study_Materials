<?php
/**
 * User Preferences: Set Cookie
 * Demonstrates setting a long-lasting cookie.
 */

// Check if the theme was passed via URL parameter
if (isset($_GET["theme"])) {
    $theme = $_GET["theme"];
    // Set cookie to expire in 30 days (86400 seconds * 30)
    setcookie("theme", $theme, time() + (86400 * 30), "/"); 
    echo "Theme set to: " . htmlspecialchars($theme);
}
?>
<!-- Links to trigger setting the theme -->
<a href="?theme=dark">Dark Mode</a> | <a href="?theme=light">Light Mode</a>