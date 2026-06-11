<?php
/**
 * Standalone Logout Script
 * Used for direct logout access bypassing the front controller.
 */

session_start();
$user = $_SESSION['user'] ?? null;

// Destroy all session data
session_destroy();

// Redirect back to the index page
// Note: Theme cookies are NOT deleted, so the user's preference remains.
header("Location: ../index.php");
exit();
?>