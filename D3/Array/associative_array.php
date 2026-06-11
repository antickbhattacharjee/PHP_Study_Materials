<?php
/**
 * Associative Array Example
 * Uses named keys instead of numeric indexes to store data.
 */

// Define an associative array
$person = [
    "name" => "Antick",
    "age" => 23,
    "city" => "Konnagar"
];

// Iterate through the array to print Key-Value pairs
// $key (or $i) holds the name, $value (or $j) holds the data
foreach ($person as $key => $value) {
    echo $key . ": " . $value . "<br>";
}

// You can access specific elements using their string key
echo "Name: " . $person["name"] . "<br>";
echo "Age: " . $person["age"] . "<br>";
?>