<!-- 
Assignment Goal: 
Take text input, save it in "input.txt" using append mode.
Provide a read button to display the contents of the file.
-->
<?php
// Handle 'Save Text' button click
if (isset($_POST['submit'])) {
    $inputText = $_POST['inputText'];
    
    // Open file in append mode ("a") to prevent overwriting existing entries
    $file = fopen("input.txt", "a"); 
    
    // Write input text to file. PHP_EOL adds a cross-platform line break
    fwrite($file, $inputText . PHP_EOL); 
    
    // Free system resources
    fclose($file); 
    
    echo "<p style='color:green;'>Text saved to input.txt</p>";
}

// Handle 'Read File' button click
if (isset($_POST['read'])) {
    // Validate file existence before attempting to read
    if (file_exists("input.txt")) {
        // Open file in read mode ("r")
        $file = fopen("input.txt", "r"); 
        
        echo "<h3>Contents of input.txt:</h3><pre>";
        
        // fgets() reads a file line by line until it reaches the end of the file (false)
        while (($line = fgets($file)) !== false) {
            // htmlspecialchars prevents potential XSS if users typed HTML tags
            echo htmlspecialchars($line); 
        }
        echo "</pre>";
        
        // Close the file
        fclose($file); 
    } else {
        echo "<p style='color:red;'>The file does not exist.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>File Handling Assignment</title>
</head>
<body>
    <form method="post" action="">
        <textarea name="inputText" rows="4" cols="50" placeholder="Enter your text here..."></textarea><br>
        <!-- The 'name' attribute determines which isset() block triggers -->
        <input type="submit" name="submit" value="Save Text">
        <input type="submit" name="read" value="Read File">
    </form>
</body>
</html>