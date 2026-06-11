<?php
/**
 * Sphere Area Calculation Example
 * This script calculates the surface area of a sphere using a given radius.
 * Note: The mathematical formula for surface area of a sphere is 4 * PI * r^2.
 * The original script uses (4/3) * PI * r^2, which is somewhat mixed with volume (4/3 * PI * r^3).
 */

// Define the mathematical constant PI
define("PI", 3.1416);

// Define the radius of the sphere as a variable
$radius = 20;

// Calculate the area using the formula provided in the curriculum.
// pow($radius, 2) is used to calculate the square of the radius.
$area = (4/3) * PI * pow($radius, 2);

// Concatenate and display the result
echo "Area is: " . $area . "<br>";
?>