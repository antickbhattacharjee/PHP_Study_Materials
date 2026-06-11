<?php
/**
 * Array Random Value Example
 * Shows how to pick a random element from an array.
 */

$fruits = ["Apple", "Banana", "Mango"];

// array_rand() returns a random KEY. 
// We use that key to access the actual value in the array.
echo $fruits[array_rand($fruits)] . "<br>";

$numbers = [5, 3, 8, 1, 7];

// Get a random number from the $numbers array
echo $numbers[array_rand($numbers)];
?>