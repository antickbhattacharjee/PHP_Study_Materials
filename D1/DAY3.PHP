<?php
/**
 * Palindrome Check Example
 * This script demonstrates how to check if a string is a palindrome
 * using PHP's built-in string reverse function.
 */

// Initialize a string variable
$string1 = "level";

// Use strrev() to reverse the string and store it in another variable
$string2 = strrev($string1); // The reverse of "level" is also "level"

// Compare the original string with the reversed string using the == operator.
// In PHP, a boolean true is printed as '1', and false is printed as an empty string.
echo "Is the string a palindrome? (1 = true, empty = false): ";
echo $string1 == $string2;
?>