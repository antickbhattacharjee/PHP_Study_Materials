<?php
/**
 * Array Random Selection
 * Simulates a simple choice comparison game using an array.
 */

// Define an array of choices
$fruits = ["Apple", "Banana", "Mango"];

// array_rand() returns a random KEY from the array, not the value.
// We use that random key to access the value in $fruits.
$comp_choice = $fruits[array_rand($fruits)];
echo "Computer choice: " . $comp_choice . "<br>";

// The user's choice is hardcoded to index 2 ("Mango")
$my_choice = $fruits[2];
echo "Your choice: " . $my_choice . "<br>";

// Compare the choices
if ($my_choice == $comp_choice) {
    echo "Choices are the same!";
} else {
    echo "Choices are different!";
}
?>