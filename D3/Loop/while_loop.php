<?php
/**
 * While Loop Example
 * Executes a block of code repeatedly as long as the condition evaluates to true.
 */

// Initialize the counter variable
$i = 1;

// The condition is checked before the block executes
while ($i <= 5) {
    // Print the current value of $i
    echo "i: $i <br>";
    
    // Increment $i so the loop will eventually terminate
    $i++;
}
?>