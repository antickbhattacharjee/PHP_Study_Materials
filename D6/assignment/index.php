<?php
/**
 * Assignment: Secured Dashboard Page
 * Accessible only to logged-in users.
 */

session_start();

// Authentication Check:
// If the 'username' session variable is NOT set, the user isn't logged in.
if (!isset($_SESSION['username'])) {
    // Redirect unauthorized users to the login page
    header("Location: login.php");
    exit();
}
?>

<!-- Display a personalized welcome message -->
<h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>

<!-- Provide a logout option -->
<a href="logout.php">Logout</a>