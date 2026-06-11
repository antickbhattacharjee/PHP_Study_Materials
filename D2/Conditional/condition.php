<?php
/**
 * Conditional Statement Example (if-elseif-else)
 * This script demonstrates how to assign grades based on marks.
 */

// Define student marks
$marks = 75;

// Check conditions from highest to lowest
if ($marks >= 90) {
    // If marks are 90 or above
    echo "Grade: A+";
} 
elseif ($marks >= 75) {
    // If marks are between 75 and 89
    echo "Grade: A";
} 
elseif ($marks >= 60) {
    // If marks are between 60 and 74
    echo "Grade: B";
} 
else {
    // If marks are below 60
    echo "Grade: C";
}
?>