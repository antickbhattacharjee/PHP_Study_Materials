<?php
/**
 * Result Processing Script Example
 * Similar to get.php, processes URL parameters.
 */

// Use isset() to determine if the parameter exists
$name = isset($_GET["name"]) ? $_GET["name"] : "Guest";
$age = isset($_GET["age"]) ? $_GET["age"] : "Unknown";

// If both name and age exist in the GET array, echo them
if (isset($_GET["name"]) && isset($_GET["age"])) {
    echo "Name: " . htmlspecialchars($_GET["name"]) . "<br>";
    echo "Age: " . htmlspecialchars($_GET["age"]);
}

// Display a greeting using the variables
// Using htmlspecialchars() to prevent XSS is best practice
echo "<br> Hello, " . htmlspecialchars($name) . "! Your age is " . htmlspecialchars($age) . ".";
?>