<!--
Ascending Pattern Assignment:
A
A B
A B C
A B C D
A B C D E
A B C D E F
-->
<?php
/**
 * Ascending Character Pattern
 * Uses nested while loops to print an increasing number of characters per row.
 */

$i = 1;

// Outer loop controls the number of rows (6 rows in this case)
while ($i <= 6) {
    $j = 1;
    $ch = 'A'; // Start with 'A' on each new row
    
    // Inner loop controls the columns/characters printed per row
    while ($j <= $i) {
        echo $ch . " "; // Print character and space
        $ch++; // Increment character (A -> B -> C...)
        $j++;  // Move to next column
    }
    
    // Line break after each row
    echo "<br>";
    $i++; // Move to next row
}
?>