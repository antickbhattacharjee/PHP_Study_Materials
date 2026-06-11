<?php
/**
 * Array Elements: Adding and Removing
 * This script demonstrates how to dynamically add and remove elements from an array.
 */

// Initialize an empty array
$cars = [];

// Adding elements to the array using empty brackets []
// This appends the value to the end of the array
$cars[] = "Toyota";
$cars[] = "BMW";
$cars[] = "Honda";
$cars[] = "TATA";

// Removing the last element of the array using array_pop()
// In this case, "TATA" will be removed.
array_pop($cars); 

// Iterating over the modified array to print the remaining elements
foreach ($cars as $car) {
    echo $car . "<br>";
}
?>