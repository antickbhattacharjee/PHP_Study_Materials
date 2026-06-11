<?php
/**
 * Cross-Site Scripting (XSS) Vulnerability Example
 * WARNING: This code is intentionally vulnerable to demonstrate XSS.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Taking user input directly without any sanitization or escaping
    $name = $_POST["name"];
    
    // Outputting the raw input directly to the browser
    // If the input contains HTML or JavaScript tags, the browser will execute them.
    echo "Hello, $name!";
}
?>

<h2>XSS Vulnerable Form</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter your name">
    <input type="submit">
</form>

<!-- 
Try submitting the following input to see the attack in action:
<script>alert('Hacked!')</script> 
-->