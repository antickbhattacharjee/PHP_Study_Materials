<?php
/**
 * Happy Number Checker
 * A happy number is defined by the following process:
 * Starting with any positive integer, replace the number by the sum of the squares of its digits.
 * Repeat the process until the number equals 1 (where it will stay), or it loops endlessly in a cycle which does not include 1.
 * Those numbers for which this process ends in 1 are happy.
 */

$num = 7; // The number to check
// The loop terminates if $num becomes 1 (Happy) or 4 (Not Happy, as 4 loops infinitely in this sequence)
while ($num != 1 && $num != 4) {
    $sum = 0;
    
    // Process each digit of the current number
    while ($num > 0) {
        $digit = $num % 10; // Get the last digit
        $sum += $digit * $digit; // Add the square of the digit to sum
        $num = (int)($num / 10); // Remove the last digit
    }
    // Update number with the sum of squares for the next iteration
    $num = $sum;
}

// Check final condition
if ($num == 1) {
    echo "Happy Number";
} else {
    echo "Not a Happy Number"; // Example: 4
}
?>