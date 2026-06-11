<?php
/**
 * Returning Multiple Values from a Function
 * Demonstrates returning an array from a function and unpacking it using list().
 */

// Function that performs multiple operations
function calculate($a, $b) {
    // Return all results packaged in a single array
    return [$a + $b, $a - $b, $a * $b, $a / $b];
}

// list() is used to assign variables as if they were an array.
// It maps the array elements returned by the function to the variables in list()
list($sum, $sub, $mul, $div) = calculate(10, 2);

// Output the extracted variables
echo "Sum: $sum, Difference: $sub, Multiplication: $mul, Division: $div";
?>