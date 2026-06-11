<?php
/**
 * Logical Operators Example
 * Demonstrates how to combine multiple conditions using AND (&&), OR (||), etc.
 */

/*
// Example of simple if-else:
$age=16;
if ($age>=18){
    echo "You are adult!<br>";
}
else {
    echo "You are minor!<br>";
}
echo "Condition Checked!";

// Example of logical AND (&&)
$age = 25;
$hasLicense = true;

// Both conditions must be true for the block to execute
if ($age >= 18 && $hasLicense) {
    echo "You can drive!";
} 
else {
    echo "You cannot drive.";
}
*/

// Finding the greatest of three numbers using Logical AND (&&)
$a = 40;
$b = 70;
$c = 60;

// Check if $a is greater than both $b AND $c
if ($a > $b && $a > $c) {
    echo $a . " is greater! <br>";
}
else {
    // If $a is not the greatest, use ternary operator to check between $b and $c
    echo ($b > $c && $b > $a) ? $b . " is greater" : $c . " is greater";
}
?>
