<?php
/**
 * Array Merge Example
 * Demonstrates combining two or more arrays into a single array.
 */

// Define two separate arrays
$a = ["Apple", "Banana"];
$b = ["Mango", "Orange"];

// Merge array $b into array $a
// The elements of $b will be appended to the end of $a
$result = array_merge($a, $b);

// Print the resulting array in a human-readable format
echo "<pre>";
print_r($result);
echo "</pre>";
?>