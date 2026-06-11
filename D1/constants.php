<?php
/**
 * PHP Constants Example
 * This script demonstrates how to define and use constants in PHP.
 */

// define() function takes two arguments: the name of the constant and its value.
// It's a common convention to use uppercase letters for constant names.
define("SITE_NAME", "My PHP Website");

// Define a mathematical constant for PI
define("PI", 3.1416);

// Output the constants using the echo statement.
// The dot (.) operator is used to concatenate strings and constants/variables.
echo "Welcome to " . SITE_NAME . "<br>";

// Output the PI constant
echo "Value of PI: " . PI . "<br>";

?>