<?php
/**
 * Recursion Example: Factorial
 * A recursive function is one that calls itself until it reaches a base condition.
 */

function factorial($n) {
    // Base Case: Without this, the function would run infinitely
    if ($n <= 1) return 1; 
    
    // Recursive Step: Multiply $n by the factorial of ($n - 1)
    return $n * factorial($n - 1);
}

$input = 5;
echo "Factorial: " . factorial($input);
?>
<!--
Visualizing the Recursion Call Stack for factorial(5):
factorial(5)
5 * factorial(4)
5 * 4 * factorial(3)
5 * 4 * 3 * factorial(2)
5 * 4 * 3 * 2 * factorial(1) // Base case reached, returns 1
Returns resolve back up the chain:
5 * 4 * 3 * 2 * 1 = 120
-->