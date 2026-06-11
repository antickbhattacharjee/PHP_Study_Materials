<?php
/**
 * Variables and Data Types Example
 * This script demonstrates how to define variables of different data types.
 */

// 1. String: A sequence of characters.
$name = "John Cena";

// 2. Integer: A whole number without a decimal point.
$age = 23;

// 3. Float: A number with a decimal point.
$height = 5.6;

// 4. Boolean: Represents true or false.
$is_student = true;

// Outputting variables by concatenating them with descriptive text.
echo "Name: " . $name . "<br>";
echo "Age: " . $age . "<br>";
echo "Height: " . $height . "<br>";

// When a boolean 'true' is printed in PHP, it outputs '1'.
echo "Is Student: " . $is_student . "<br>";

// Using a ternary operator to output a human-readable "Yes" or "No" for the boolean.
// Format: (condition ? true_result : false_result)
echo "Is Student (Formatted): " . ($is_student ? "Yes" : "No");
?>