<?php
/**
 * Assignment: Logout Script
 * Destroys session data to log the user out.
 */

session_start();

// Destroy all data registered to a session
session_destroy();

// Redirect back to the login page
header("Location: login.php");
exit();
?>