<?php
/**
 * Default Arguments in Functions
 * Demonstrates how to set a default value for a function parameter.
 */

// The parameter $name has a default value of "Guest"
function greet($name = "Guest") {
    return "Hello, $name!";
}

// Since no argument is passed, it uses the default "Guest"
echo greet();  // Outputs: Hello, Guest!
?>