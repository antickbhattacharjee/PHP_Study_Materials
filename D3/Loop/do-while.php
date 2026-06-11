<?php
/**
 * Do-While Loop Example
 * This loop executes its code block AT LEAST ONCE before checking the condition.
 */

$count = 1; // Initialize the counter

do {
    // This code will always run at least one time
    echo "This will run at least once.<br>";
    
    // Increment the counter
    $count++;
    
} while ($count <= 4); /* condition is checked AFTER the execution */
?>