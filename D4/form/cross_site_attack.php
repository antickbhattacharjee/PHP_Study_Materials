<?php
/**
 * Cross-Site Scripting (XSS) Vulnerability Example
 * WARNING: This script demonstrates vulnerable code.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];  // DANGER: No XSS protection!
    
    // If a user submits <script>alert('XSS Attack!')</script>,
    // the browser will execute the Javascript!
    echo "Hello, $name!";
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    <button type="submit">Submit</button>
</form>

<!-- Try submitting this snippet in the input box to see the attack: -->
<!-- <script>alert('XSS Attack!')</script> -->
