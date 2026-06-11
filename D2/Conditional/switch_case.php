<?php
/**
 * Switch Case Example
 * This script uses a switch statement to perform different actions based on the day.
 */

$day = "Monday"; // Change this to test other days

// Evaluate the variable $day
switch ($day) {
    case "Monday":
        // Execute if $day is "Monday"
        echo "Start of the week!";
        break; // Exit the switch block
        
    case "Friday":
        // Execute if $day is "Friday"
        echo "Weekend is near!";
        break; // Exit the switch block
        
    default:
        // Execute if none of the above cases match
        echo "It's a regular day.";
        // break is not strictly needed in default, but good practice
        break; 
}
?>