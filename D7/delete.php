<?php
/**
 * File Deletion Example
 * Checks if a file exists, then deletes it from the server.
 */

// Always verify the file exists before trying to delete it
if (file_exists("example.txt")) {
    
    // unlink() is the PHP function used to delete files
    unlink("example.txt"); 
    
    echo "File deleted successfully!";
} else {
    echo "File does not exist!";
}
?>