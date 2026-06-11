<?php
/**
 * $_REQUEST Superglobal Example
 * $_REQUEST is an array that contains data from $_GET, $_POST, and $_COOKIE.
 */

// Checking if data exists in $_REQUEST
if (isset($_REQUEST["name"]) && isset($_REQUEST["age"])) {
    // Escaping output to prevent XSS
    $name = htmlspecialchars($_REQUEST["name"]);
    $age = htmlspecialchars($_REQUEST["age"]);
    
    // $_SERVER["REQUEST_METHOD"] tells us whether the page was accessed via GET or POST
    $method = $_SERVER["REQUEST_METHOD"]; 

    echo "Data received via: $method<br>";
    echo "Name: $name<br>";
    echo "Age: $age";
} else {
    echo "No data received!";
}
?>

<!-- Even though the form is GET, $_REQUEST can still read the data -->
<form action="request.php" method="GET">
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age"><br>
    <button type="submit">Submit</button>
</form>
