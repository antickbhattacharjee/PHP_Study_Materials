<?php
/**
 * Required Field Validation
 * Checking if an input field is empty before processing.
 */

$error = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // empty() returns true if the variable is not set or has a falsey value (like an empty string)
    if (empty($_POST["name"])) {
        $error = "Name is required!";
    } else {
        echo "Hello, " . htmlspecialchars($_POST["name"]);
    }
}
?>

<form method="POST">
    <!-- Display the error message in red if there is one -->
    <span style="color: red;"><?php echo $error; ?></span><br>
    Name: <input type="text" name="name">
    <button type="submit">Submit</button>
</form>