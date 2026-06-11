<?php
/**
 * Perfect Number Checker
 * A perfect number is a positive integer that is equal to the sum of its proper divisors 
 * (excluding the number itself). Example: 6 (1 + 2 + 3 = 6), 28 (1 + 2 + 4 + 7 + 14 = 28)
 */

$number = 8; // Change this value to test other numbers
$sum = 0; // Initialize sum of divisors

// Loop from 1 up to half of the number
for ($i = 1; $i <= $number / 2; $i++) {
    // If the number is perfectly divisible by $i, it is a proper divisor
    if ($number % $i == 0) {
        $sum += $i; // Add the divisor to the sum
    }
}

// Check if the calculated sum equals the original number
if ($sum == $number) {
    echo "$number is a perfect number.";
} else {
    echo "$number is not a perfect number.";
}
?>