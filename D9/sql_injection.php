<?php
/**
 * SQL Injection Vulnerability Example
 * WARNING: This code is intentionally vulnerable to demonstrate SQL Injection.
 */

$conn = new mysqli("localhost", "root", "", "trt_db");

// Taking input via GET for easy demonstration in the URL
if (isset($_GET['username']) && isset($_GET['password'])) {
    $username = $_GET['username']; // Expected: admin
    $password = $_GET['password']; // Expected: admin123

    // VULNERABLE: Direct concatenation of user input into the SQL query
    $sql = "SELECT * FROM users WHERE username='$username' AND password='$password'"; 
    
    echo "<b>Generated SQL Query:</b> <br>$sql <br><br>";

    // Executing the raw query
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        echo "<span style='color: green;'>Login Successful!</span>";
    } else {
        echo "<span style='color: red;'>Invalid Credentials!</span>";
    }
}
?>
<hr>
<form action="sql_injection.php" method="GET">
    <h3>Vulnerable Login Form</h3>
    <label>Username:</label>
    <input type="text" name="username"><br><br>
    <label>Password:</label>
    <input type="text" name="password"><br><br>
    <input type="submit" value="Login">
</form>

<!--
SQL Injection Attack Explanation:
If an attacker inputs the following into the Username field:
admin' OR '1'='1' -- 

The resulting query becomes:
SELECT * FROM users WHERE username='admin' OR '1'='1' -- AND password=''

Because '1'='1' is always true, and the -- comments out the rest of the query,
the attacker is successfully logged in without needing the password!
-->