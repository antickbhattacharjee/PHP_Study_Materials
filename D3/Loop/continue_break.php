<?php
/**
 * Break and Continue Example
 * This script shows how to skip loop iterations (continue) and terminate loops early (break).
 */

$i = 1;

while ($i <= 10) {
    // If $i equals 4, increment and skip the rest of the loop block
    if ($i == 4) {
        $i++;
        continue; // Skip the rest of the loop when $i is 4
    }
    
    // If $i equals 8, exit the loop entirely
    if ($i == 8) {
        break; // Exit the loop when $i is 8
    }
    
    // Print the current value of $i
    echo "Current value: $i<br>";
    
    // Increment $i for the next iteration
    $i++;
}
?>