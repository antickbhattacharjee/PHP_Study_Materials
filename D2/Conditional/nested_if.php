<?php
/**
 * Nested IF Statement Example
 * This script demonstrates an 'if' statement inside another 'if' statement.
 */

// Define variables
$age = 18;
$hasLicense = true;

// First check: Is the person old enough?
if ($age >= 18) {
    // Second check (nested): Does the person have a license?
    if ($hasLicense == true){
        echo "You can drive!";
    }
    else {
        // Person is old enough, but no license
        echo "You need license!";
    }
}
else {
    // Person is not old enough
    echo "You can't drive!";
}
?>