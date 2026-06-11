<!-- success.php -->
<?php
/**
 * Success Page & Session Retrieval
 * Displays data passed via session from form.php.
 */

session_start(); // Resume the existing session

// Check if age exists in session and if the user is 18 or older
if (!isset($_SESSION["age"]) || $_SESSION["age"] < 18) {
    echo "You are not eligible (Age must be 18+)";
    exit(); // Stop rendering the rest of the page
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Submission Success</title>
    <style>
        .submitted {
            color: green;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h2 class="submitted">Submitted</h2>
    <!-- Output the session variables -->
    <p><strong>Name:</strong> <?= $_SESSION["name"] ?></p>
    <p><strong>Age:</strong> <?= $_SESSION["age"] ?></p>
    <p><strong>Address:</strong> <?= $_SESSION["address"] ?></p>
    <p><strong>Email:</strong> <?= $_SESSION["email"] ?></p>
    <p><strong>Mobile Number:</strong> <?= $_SESSION["number"] ?></p>
</body>
</html>
