<?php
/**
 * Vowel Counter Function
 * Calculates the number of vowels within a given string.
 */

function countVowels($str) {
    // Define an array of vowels
    $vowels = ['a', 'e', 'i', 'o', 'u'];
    $count = 0; // Initialize vowel count
    
    // strtolower($str) converts the string to lowercase so we don't have to check capital vowels
    // str_split() converts the string into an array of individual characters
    foreach (str_split(strtolower($str)) as $ch) {
        // in_array() checks if the character exists in the $vowels array
        if (in_array($ch, $vowels)) {
            $count++; // Increment count if it's a vowel
        }
    }
    
    // Return the final count
    return $count;
}

echo "Vowels: " . countVowels("Hello World");
?>
