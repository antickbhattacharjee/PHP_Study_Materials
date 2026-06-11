<?php
/**
 * Cross-Site Scripting (XSS) Prevention
 * Demonstrates the proper way to handle user input before outputting it.
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // htmlspecialchars() converts special characters like < and > into &lt; and &gt;
    // This neutralizes any malicious HTML/JS injected by the user.
    $name = htmlspecialchars($_POST["name"]);
    echo "Hello, $name!";
}
?>

<form method="POST">
    Name: <input type="text" name="name"><br>
    <button type="submit">Submit</button>
</form>