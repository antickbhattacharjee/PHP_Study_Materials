<?php
/**
 * Multi-Dimensional Array Example
 * An array that contains one or more arrays.
 */

// Define a 2D array representing students and their grades
$students = [
    ["John", "A", 90], // Index 0
    ["Alice", "B", 80], // Index 1
    ["Mark", "C", 70]   // Index 2
];

// Accessing the elements:
// $students[0] points to the first array ["John", "A", 90]
// $students[0][0] points to "John"
// $students[0][1] points to "A"
echo "Student: " . $students[0][0] . ", Grade: " . $students[0][1] . "<br>";
?>