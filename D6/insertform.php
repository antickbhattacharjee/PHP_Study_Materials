<?php
/**
 * Database Insert via Form (Dynamic Data & Prepared Statements)
 * Demonstrates securely inserting user-submitted data into the database.
 */

$host = "localhost";
$username = "root";
$password = "";
$database = "mydb";

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully!<br>";

// Check if form was submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve form data
    $username = $_POST["username"];
    $email = $_POST["email"];
    $age = $_POST["age"];

    // 1. Prepare the SQL Statement with placeholders (?)
    // This prevents SQL injection by ensuring data is treated strictly as values.
    $sql = $conn->prepare("INSERT INTO users (username, email, age) VALUES (?, ?, ?)");
    
    // 2. Bind the parameters to the placeholders
    // "ssi" specifies the variable types: s = string, s = string, i = integer
    $sql->bind_param("ssi", $username, $email, $age);

    // 3. Execute the statement
    if ($sql->execute()) {
        echo "New record created successfully!";
    } else {
        echo "Error: " . $sql->error;
    }
    
    // Close the statement
    $sql->close();
}

// Close the connection
$conn->close();
?>

<!-- HTML Form for User Input -->
<form method="POST">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required>
    <br>
    
    <label for="email">Email</label>
    <input type="email" id="email" name="email" required>
    <br>
    
    <label for="age">Age</label>
    <input type="number" id="age" name="age" required>
    <br>
    
    <input type="submit" value="Insert">
</form>