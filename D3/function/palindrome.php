<?php
/**
 * Recursive Palindrome Checker
 * Checks if a string is a palindrome by comparing characters recursively from the outside in.
 */

// Recursive function definition
function isPalindrome($str, $start, $end) {
    // Base Case: If the start index meets or crosses the end index, all characters matched
    if ($start >= $end) {
        return true;
    }
    
    // If the characters at the current start and end positions do not match, it's not a palindrome
    if ($str[$start] != $str[$end]) {
        return false;
    }
    
    // Recursive Step: Call the function again, moving the pointers inwards
    return isPalindrome($str, $start + 1, $end - 1);
}

// Main Logic
// strtolower() ensures the check is case-insensitive
$input = strtolower("Level");

// Initial call: start index is 0, end index is length - 1
if (isPalindrome($input, 0, strlen($input) - 1)) {
    echo "Palindrome\n";
} else {
    echo "Not a Palindrome\n";
}
?>
