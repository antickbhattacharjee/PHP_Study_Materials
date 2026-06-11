<?php
/**
 * Function to Find Maximum Value
 * Uses PHP's built-in max() function inside a custom user-defined function.
 */

// This function accepts three arguments
function findMax($a, $b, $c) {
    // max() returns the parameter with the highest value
    return max($a, $b, $c);
}

// Call the function and print the result
echo "Max: " . findMax(4, 9, 2);
?>
