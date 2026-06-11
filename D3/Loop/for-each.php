<?php
/**
 * Foreach Loop Example
 * The foreach loop works specifically with arrays, iterating over each element.
 */

// Define an array of colors
$colors = ["Red", "Green", "Blue"];

// Iterate through the array
// The syntax is foreach($array_variable as $value_variable)
foreach ($colors as $color) {
    echo "Color: $color <br>";
}
?>