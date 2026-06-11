<?php
/**
 * Simple User Defined Function
 * Demonstrates basic function creation and returning a value.
 */

// Define the function that accepts one parameter
function greet($name) {
    // Using double quotes allows string interpolation
    return "Hello, $name!";
}

// Output the returned value
echo greet("Antick");
?>