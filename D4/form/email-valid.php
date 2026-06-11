<?php
/**
 * Email Validation using Built-in Filter
 */

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST["email"];
    
    // FILTER_VALIDATE_EMAIL is a PHP constant used to validate email strings securely
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format!";
    } else {
        echo "Valid Email: $email";
    }
}
?>

<form method="POST">
    Email: <input type="text" name="email"><br>
    <button type="submit">Submit</button>
</form>
