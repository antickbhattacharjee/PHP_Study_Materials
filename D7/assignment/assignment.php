<?php
/**
 * Assignment: Form to File Append
 * Captures user input from an HTML form and appends it to a text file.
 */

// Check if form was submitted via POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $name = $_POST["name"];
    $age = $_POST["age"];
    $gender = $_POST["gender"];

    // Open (or create) 'myfile.txt' in append mode
    $file = fopen("myfile.txt", "a");
    
    // Write a formatted string to the file, preceded by a newline
    fwrite($file, "\n$name, $age, $gender");
    
    // Close the file stream
    fclose($file);
    
    echo "New record written successfully!";
}
?>

<!-- HTML Form for User Input -->
<form method="POST">
    <input type="text" name="name" placeholder="Please enter your full name" required><br>
    <input type="number" name="age" placeholder="Enter your age" required><br>
    
    <label>Gender</label>
    <select name="gender">
        <option value="male">Male</option>
        <option value="female">Female</option>
        <option value="others">Others</option>
    </select>
    <br>

    <input type="submit" value="Submit">
</form>
