<?php
/**
 * SQL Injection Prevention Example
 * Demonstrates the use of Prepared Statements to secure database queries.
 */

$conn = new mysqli("localhost", "root", "", "trt_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // trim() removes whitespace from the beginning and end of the string
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    
    // Securely echoing the received username to prevent XSS on the output
    echo "<b>Received:</b> Username = " . htmlspecialchars($username) . "<br>";
    
    // SECURE: Prepare the SQL statement using placeholders (?)
    // The database engine pre-compiles the SQL logic, ensuring the input is treated strictly as data.
    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? AND password = ?");

    if (!$stmt) {
        die("Prepare failed: " . $conn->error);
    }

    // Bind the parameters to the placeholders
    // "ss" indicates that both parameters are strings
    $stmt->bind_param("ss", $username, $password);
    
    // Execute the statement
    $stmt->execute();
    
    // Get the result set
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        echo "<span style='color: green;'>Login Successful!</span>";
    } else {
        echo "<span style='color: red;'>Invalid Credentials!</span>";
    }

    $stmt->close();
}

$conn->close();
?>

<form method="POST" action="prevent_injection.php">
    <h3>Secure Login Form</h3>
    Username: <input type="text" name="username"><br><br>
    Password: <input type="password" name="password"><br><br>
    <input type="submit" value="Login">
</form>
