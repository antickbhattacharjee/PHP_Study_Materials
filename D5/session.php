<?php
/**
 * PHP Sessions Example
 * Demonstrates starting a session, storing variables, and destroying the session.
 */

// session_start() must be the very first thing in your document. Before any HTML tags.
session_start(); 

// Store data in the $_SESSION superglobal array
$_SESSION["username"] = "Antick";
$_SESSION["role"] = "Admin";

// Accessing the session data
if (isset($_SESSION["username"])) {
    echo "Session has been started! <br>";
    echo "Welcome, " . $_SESSION["username"] . "!";
    echo " Your role is: " . $_SESSION["role"];
} else {
    echo "No session found!";
}

// session_destroy() removes all session data stored on the server
session_destroy();

// Let's check if the session variables still exist immediately after destruction
if (isset($_SESSION["username"])) {
    // Note: The variables in $_SESSION array are still accessible in this specific script execution
    // However, on the NEXT page load, they will be gone because the session file on the server is destroyed.
    echo "<br>Session is still active (in memory for this request)";
} else {
    echo "<br>Session has been destroyed";
}
?>