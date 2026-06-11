<?php
/**
 * File Append Example
 * Opens a file and adds new content to the end without erasing existing content.
 */

// 1. Open file in append mode ("a")
// If example.txt doesn't exist, PHP will attempt to create it.
$file = fopen("example.txt", "a"); 

// 2. Write data to the file
// \n is a newline character, ensuring the appended text starts on a new line
fwrite($file, "\nThis is additional content.");

// 3. Always close the file resource to free up memory
fclose($file);

echo "Content appended successfully!";
?>