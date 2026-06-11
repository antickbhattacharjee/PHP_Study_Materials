<?php
/**
 * Logout Script
 * Destroys the current user session and redirects to the homepage.
 */

session_start(); // Must start the session before destroying it
session_destroy(); // Clears all session variables and destroys the session file

// Redirect back to the index page
// Note: Changed INDEX.php to index.php for better case-sensitivity compliance
header("Location: index.php");
exit();
?>