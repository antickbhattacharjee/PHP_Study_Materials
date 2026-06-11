<?php
/**
 * Hollow Diamond Pattern
 * Uses nested for loops to print a diamond outline using asterisks.
 */

$n = 5; // Half-height of the diamond
$a = "&nbsp;&nbsp;"; // HTML space entity

// --- Upper part of hollow diamond ---
for ($i = 1; $i <= $n; $i++) {
    // 1. Print leading spaces
    for ($j = $n; $j > $i; $j--) {
        echo $a;
    }
    
    // 2. Print asterisks or spaces for the hollow middle
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        // Print an asterisk ONLY at the first or last position of the row
        if ($k == 1 || $k == (2 * $i - 1)) {
            echo "*";
        }
        else {
            echo $a; // Print space inside the diamond
        }
    }
    echo "<br>";
}

// --- Lower part of hollow diamond ---
for ($i = $n - 1; $i >= 1; $i--) {
    // 1. Print leading spaces
    for ($j = $n; $j > $i; $j--) {
        echo $a;
    }
    
    // 2. Print asterisks or spaces for the hollow middle
    for ($k = 1; $k <= (2 * $i - 1); $k++) {
        // Print an asterisk ONLY at the first or last position of the row
        if ($k == 1 || $k == (2 * $i - 1)) {
            echo "*";
        }
        else {
            echo $a; // Print space inside the diamond
        }
    }
    echo "<br>";
}
?>