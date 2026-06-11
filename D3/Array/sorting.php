<?php
/**
 * Array Sorting Example
 * Demonstrates sorting an array in ascending order.
 */

$numbers = [5, 3, 8, 1, 7];

// sort() sorts an indexed array in ascending order
// Note: sort() modifies the original array and returns a boolean
sort($numbers);

// Print the sorted array
echo "<pre>";
print_r($numbers);
echo "</pre>";
?>
