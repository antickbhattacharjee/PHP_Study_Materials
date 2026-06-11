<?php
/**
 * Solid Diamond Pattern
 * Uses nested while loops to print a diamond shape made of asterisks.
 */

$rows = 5; // Half-height of the diamond
$i = 1;
$n = "&nbsp;&nbsp;"; // HTML space entity to format spaces properly

// --- Upper part of the diamond ---
while ($i <= $rows) {
    // 1. Print leading spaces
    $j = $rows - $i;
    while ($j > 0) {
        echo "$n";
        $j--;
    }
    
    // 2. Print asterisks
    $k = 1;
    while ($k <= (2 * $i - 1)) {
        echo "*";
        $k++;
    }
    
    // Move to next line
    echo "<br>";
    $i++;
}

// --- Lower part of the diamond ---
$i = $rows - 1; // Start one row less than the middle
while ($i >= 1) {
    // 1. Print leading spaces
    $j = $rows - $i;
    while ($j > 0) {
        echo "$n";
        $j--;
    }
    
    // 2. Print asterisks
    $k = 1;
    while ($k <= (2 * $i - 1)) {
        echo "*";
        $k++;
    }
    
    // Move to next line
    echo "<br>";
    $i--;
}
?>