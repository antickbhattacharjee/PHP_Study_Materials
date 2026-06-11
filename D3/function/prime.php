<?php
/**
 * Prime Number Checker Function
 * Checks if a number is divisible by anything other than 1 and itself.
 */

function isPrime($num) {
    // Numbers less than or equal to 1 are not prime
    if ($num <= 1) return false;
    
    // Loop from 2 up to the number (exclusive)
    for ($i = 2; $i < $num; $i++) {
        // If the number is evenly divisible by $i, it is not prime
        if ($num % $i == 0) return false;
    }
    
    // If no divisors were found, the number is prime
    return true;
}

// Test the function
echo isPrime(15) ? "Prime" : "Not Prime";
?>
