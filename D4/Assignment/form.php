<?php
/**
 * Comprehensive Form Validation Example
 * Demonstrates validation of various input types and session-based redirection.
 */

// Initialize variables to store user input and potential error messages
$nameErr = $ageErr = $addressErr = $emailErr = $numberErr = "";
$name = $age = $address = $email = $number = "";

// Check if the form was submitted via POST method
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $valid = true; // Flag to track overall form validity

    // 1. Name Validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
        $valid = false;
    } else {
        $name = $_POST["name"];
        // Check if name only contains letters and whitespace
        if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
            $nameErr = "Only letters and white space allowed";
            $valid = false;
        }
    }

    // 2. Age Validation
    if (empty($_POST["age"])) {
        $ageErr = "Age is required";
        $valid = false;
    } else {
        $age = $_POST["age"];
    }

    // 3. Address Validation
    if (empty($_POST["address"])) {
        $addressErr = "Address is required";
        $valid = false;
    } else {
        $address = $_POST["address"];
    }

    // 4. Email Validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
        $valid = false;
    } elseif (!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)) {
        // filter_var is a built-in PHP function to validate common formats
        $emailErr = "Invalid email format";
        $valid = false;
    } else {
        $email = $_POST["email"];
    }

    // 5. Mobile Number Validation
    if (empty($_POST["number"])) {
        $numberErr = "Mobile number is required";
        $valid = false;
    } elseif (!preg_match("/^[0-9]{10}$/", $_POST["number"])) {
        // Must be exactly 10 digits
        $numberErr = "Enter 10 digit mobile number";
        $valid = false;
    } else {
        $number = $_POST["number"];
    }

    // If all fields are valid, store them in a Session and redirect
    if ($valid) {
        session_start(); // Start the session
        $_SESSION["name"] = $name;
        $_SESSION["age"] = $age;
        $_SESSION["address"] = $address;
        $_SESSION["email"] = $email;
        $_SESSION["number"] = $number;
        
        // Redirect the user to the success page
        header("Location: success.php");
        exit(); // Stop script execution after redirect
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Validation</title>
</head>
<body>
    <h2>User Details Form</h2>
    <!-- The form submits to itself because action="" -->
    <form method="post" action="">
        Name: <input type="text" name="name" value="<?= $name ?>">
        <span style="color:red;">* <?= $nameErr ?></span><br><br>

        Age: <input type="number" name="age" value="<?= $age ?>">
        <span style="color:red;">* <?= $ageErr ?></span><br><br>

        Address: <input type="text" name="address" value="<?= $address ?>">
        <span style="color:red;">* <?= $addressErr ?></span><br><br>

        Email: <input type="text" name="email" value="<?= $email ?>">
        <span style="color:red;">* <?= $emailErr ?></span><br><br>

        Mobile Number: <input type="text" name="number" value="<?= $number ?>">
        <span style="color:red;">* <?= $numberErr ?></span><br><br>

        <input type="submit" value="Submit">
    </form>
</body>
</html>
