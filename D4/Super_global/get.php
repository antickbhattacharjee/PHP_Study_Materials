<?php
/**
 * $_GET Superglobal Example
 * Handles variables passed to the script via URL parameters.
 */

// Use isset() to check if the variable exists in the URL, otherwise provide a default
$name = isset($_GET["name"]) ? $_GET["name"] : "Guest";
$age = isset($_GET["age"]) ? $_GET["age"] : "Unknown";

// If both variables were explicitly provided in the URL
if (isset($_GET["name"]) && isset($_GET["age"])) {
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Age: " . htmlspecialchars($age) . "<br>";
}

echo "Hello, " . htmlspecialchars($name) . "! Your age is " . htmlspecialchars($age) . ".";
?>
<form method="GET" action="get.php">
    <!-- Notice method="GET". Data will be appended to the URL as ?name=value&age=value -->
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age"><br>
    <button type="submit">Submit</button>
</form>

<!--
Notes on isset():
$VAR1 = "HELLO";
$VAR2 = NULL;
var_dump(isset($VAR1)); // bool(true)
var_dump(isset($VAR2)); // bool(false)
var_dump(isset($VAR3)); // bool(false)
-->