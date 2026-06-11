<?php
/**
 * $_POST Superglobal Example
 * Handles variables passed to the script via the HTTP POST method (invisible in URL).
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Access variables from the $_POST array using the input names
    // Always use htmlspecialchars() on user input before outputting to prevent XSS
    echo "Name: " . htmlspecialchars($_POST["name"]) . "<br>";
    echo "Age: " . htmlspecialchars($_POST["age"]);
}
?>

<form method="POST">
    <!-- Notice method="POST". Data is sent in the request body, not the URL -->
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age"><br>
    <button type="submit">Submit</button>
</form>