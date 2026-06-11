<?php
/**
 * Cross-Site Scripting (XSS) Prevention Example
 * Demonstrates how to securely output user data.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // VULNERABLE: $name = $_POST["name"];
    
    // SECURE: Use htmlspecialchars() to convert special characters into HTML entities.
    // ENT_QUOTES ensures both single and double quotes are escaped.
    // 'UTF-8' ensures the character encoding is handled correctly.
    $name = htmlspecialchars($_POST["name"], ENT_QUOTES, 'UTF-8');
    
    // The browser will now render the script tags as plain text instead of executing them.
    echo "Hello, $name!";
}
?>

<h2>XSS Protected Form</h2>
<form method="POST">
    <input type="text" name="name" placeholder="Enter your name">
    <input type="submit">
</form>

<!-- 
Try submitting the following input again. It will be printed safely:
<script>alert('Hacked!')</script> 
-->