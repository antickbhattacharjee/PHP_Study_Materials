<?php
/**
 * File Write Example
 * Opens a file for writing. Erases existing content!
 */

// 1. Open file in write mode ("w")
// If the file exists, its contents are truncated (wiped out).
// If the file does not exist, it is created.
$file = fopen("example.txt", "w"); 

$text = "Hello, this is a testing write";

// 2. Write data to the file pointer
fwrite($file, $text); 

// 3. Close the file resource
fclose($file); 

echo "File written successfully!";
?>