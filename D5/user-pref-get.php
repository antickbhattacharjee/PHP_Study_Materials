<?php
/**
 * User Preferences: Read Cookie
 * Demonstrates retrieving a cookie that might have been set by another script.
 */

// Check if the cookie 'theme' exists. If so, use it; otherwise, use 'light'
$theme = isset($_COOKIE["theme"]) ? $_COOKIE["theme"] : "light";

// Inline CSS to style the body based on the cookie value
echo "<body style='background-color: " . ($theme == "dark" ? "#333" : "#fff") . "; color: " . ($theme == "dark" ? "#fff" : "#000") . ";'>";
echo "<h1>Welcome! Your selected theme is: " . htmlspecialchars($theme) . "</h1>";
?>
