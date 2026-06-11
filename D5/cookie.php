<?php
/**
 * PHP Cookies Example
 * Demonstrates creating, reading, and deleting cookies.
 */

// setcookie() must appear BEFORE the <html> tag or any output.
// Parameters: Name, Value, Expiration Time, Path
// time() + 5 means the cookie expires in 5 seconds.
// "/" means the cookie is available across the entire website.
setcookie("user", "Antick", time() + 5, "/"); 

// Reading the cookie
// $_COOKIE is an associative array of variables passed to the current script via HTTP Cookies.
if (isset($_COOKIE["user"])) {
    echo "Welcome back, " . htmlspecialchars($_COOKIE["user"]);
} else {
    echo "No cookie found!";
}
    
// To delete a cookie, we set its expiration time to a point in the past.
/*
setcookie("user", "John", time() - 10, "/");
if (isset($_COOKIE["user"])) {
    echo "Welcome back, " . $_COOKIE["user"];
}
echo "<br>Cookie deleted!";
*/
?>
