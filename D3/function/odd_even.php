<?php
/**
 * Odd / Even Checker Function
 * Uses the modulus operator to determine if a number is even or odd.
 */

// Function takes one number as an argument
function Even($num) {
    // If the number is divisible by 2 with no remainder, it is Even
    // Using a ternary operator for a compact return statement
    return $num % 2 == 0 ? "Even" : "Odd";
}

// Call the function with 7
echo Even(7);  // Output: Odd
?>
