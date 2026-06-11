<?php
/**
 * String Manipulation Functions Example
 * This script demonstrates the usage of various built-in PHP string functions.
 */

// Define a test string
$str = "Hello, PHP!";
$a = $str; // Assigning the same string to another variable (not actively used later, just demonstration)

// Print the original string
echo $str . "<br>";

// 1. strlen(): Returns the length of the string (number of characters).
echo "String Length: " . strlen($str) . "<br>";

// 2. str_word_count(): Returns the number of words in the string.
echo "Word Count: " . str_word_count($str) . "<br>";

// 3. strrev(): Reverses the string completely.
echo "Reversed: " . strrev($str) . "<br>";

// 4. strpos(): Searches for a specific text within a string and returns the starting index.
//    If the text is not found, it returns false.
echo "Position of 'PHP': " . strpos($str, "PHP") . "<br>";

// 5. str_replace(): Replaces all occurrences of the search string with the replacement string.
//    Arguments: (search_for, replace_with, original_string)
echo "Replace 'PHP' with 'World': " . str_replace("PHP", "World", $str);
?>

<!---
Summary of Functions:
- String length -> strlen(variable name)
- Word count -> str_word_count(variable name)
- Reverse string -> strrev(variable name)
- Position of word -> strpos(variable name, word)
- Replace word -> str_replace(word want to replace, word want to replaced by, variable name)
-->