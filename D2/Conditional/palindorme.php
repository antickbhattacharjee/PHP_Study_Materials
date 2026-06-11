<!-- A PHP program to check if a number is a palindrome using for loop -->
<?php
/**
 * Number Palindrome Checker
 * This script checks if a given number reads the same forwards and backwards.
 */

$number = 123; // You can change this number to test with other numbers
$originalNumber = $number; // Store the original number for final comparison
$reversedNumber = 0; // Initialize the reversed number variable

// Loop to reverse the digits of the number
// Initialization: $num = $number
// Condition: $num != 0
// Iteration: Divide $num by 10 and cast to int to remove the last digit
for ($num = $number; $num != 0; $num = (int)($num / 10)) {
    // Extract the last digit using modulus operator
    $digit = $num % 10;
    
    // Append the digit to the reversed number
    $reversedNumber = $reversedNumber * 10 + $digit;
}

// Compare the fully reversed number to the original number
if ($originalNumber == $reversedNumber) {
    echo "$originalNumber is a palindrome.";
} else {
    echo "$originalNumber is not a palindrome.";
}
?>