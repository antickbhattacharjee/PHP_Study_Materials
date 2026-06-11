<?php
/**
 * Simple Wrapper Function for String Reversal
 * Just a user-defined function wrapping the native strrev() function.
 */

function reverseStr($str) {
    // Return the reversed string
    return strrev($str);
}

// Call the function
echo reverseStr("hello");
?>
