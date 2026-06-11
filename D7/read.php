<?php
/**
 * File Reading Example
 * Opens a file, reads its entire contents, and displays it.
 */

// 1. Open file in read mode ("r")
$file = fopen("example.txt", "r"); 

// 2. Check if the file was opened successfully (optional but good practice)
if ($file) {
    // fread() requires the file pointer and the number of bytes to read
    // filesize() dynamically determines the exact byte size of the file
    $content = fread($file, filesize("example.txt")); 
    
    // 3. Close the file
    fclose($file);
    
    // Output the contents
    echo "File Content: " . htmlspecialchars($content);
} else {
    echo "Unable to open file.";
}
?>